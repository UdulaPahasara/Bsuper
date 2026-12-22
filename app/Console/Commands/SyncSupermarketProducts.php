<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class SyncSupermarketProducts extends Command
{
    private const PRODUCTS_API = 'https://foodapi.seyone.dev/api/v1/products';
    private const INGREDIENT_PRICE_API = 'https://foodapi.seyone.dev/api/v1/ingredients/%s/price';
    private const ALL_PRODUCTS_PAGE_LIMIT = 100;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'catalog:sync
                            {--terms=milk,rice,sugar,tea,oil,dhal : Comma-separated search terms}
                            {--file= : Path to a local FoodRepo JSON dump file}
                            {--ingredient-id= : Fetch from /api/v1/ingredients/{id}/price}
                            {--limit=50 : Maximum number of items to process per source}
                            {--all-products : Paginate through all products via ?page=&limit=100}
                            {--max-pages=0 : Maximum pages to fetch when using --all-products (0 = unlimited)}
                            {--dry-run : Preview mapped products without writing to the database}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import FoodRepo Sri Lankan supermarket products into the local catalog safely.';

    public function handle(): int
    {
        $isDryRun = (bool) $this->option('dry-run');
        $allProducts = (bool) $this->option('all-products');
        $maxPages = max(0, (int) $this->option('max-pages'));
        $limit = max(1, (int) $this->option('limit'));
        $filePath = $this->option('file');
        $ingredientId = $this->option('ingredient-id');

        $stats = [
            'fetched' => 0,
            'skipped' => 0,
            'categories_created' => 0,
            'products_upserted' => 0,
            'errors' => 0,
        ];

        if ($isDryRun) {
            $this->warn('DRY-RUN MODE: No database changes will be made.');
        }

        if ($allProducts) {
            $this->syncAllProducts($maxPages, $isDryRun, $stats);
        } elseif (is_string($filePath) && trim($filePath) !== '') {
            $items = $this->loadFromFile(trim($filePath), $stats);
            $this->processItems($items, 'Uncategorized', $limit, $isDryRun, $stats);
        } elseif (is_string($ingredientId) && trim($ingredientId) !== '') {
            $id = trim($ingredientId);
            $url = sprintf(self::INGREDIENT_PRICE_API, urlencode($id));
            $items = $this->fetchFromUrl($url, [], "ingredient:{$id}", $stats);
            $this->processItems($items, 'Uncategorized', $limit, $isDryRun, $stats);
        } else {
            $terms = array_values(array_filter(array_map(
                static fn (string $term): string => trim($term),
                explode(',', (string) $this->option('terms'))
            )));

            if ($terms === []) {
                $this->error('No valid search terms provided.');

                return self::FAILURE;
            }

            foreach ($terms as $term) {
                $this->info("Fetching products for term: \"{$term}\"...");
                $items = $this->fetchFromUrl(self::PRODUCTS_API, ['query' => $term], $term, $stats);
                $this->processItems($items, $term, $limit, $isDryRun, $stats);
            }
        }

        $this->newLine();
        $this->info(sprintf(
            'Summary — Fetched: %d | Skipped: %d | Categories Created: %d | Products Upserted: %d | Errors: %d',
            $stats['fetched'],
            $stats['skipped'],
            $stats['categories_created'],
            $stats['products_upserted'],
            $stats['errors']
        ));

        return $stats['errors'] > 0 && $stats['fetched'] === 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * @param array<string, int> $stats
     */
    private function syncAllProducts(int $maxPages, bool $isDryRun, array &$stats): void
    {
        $page = 1;

        while (true) {
            if ($maxPages > 0 && $page > $maxPages) {
                break;
            }

            try {
                $response = Http::timeout(10)->acceptJson()->get(self::PRODUCTS_API, [
                    'page' => $page,
                    'limit' => self::ALL_PRODUCTS_PAGE_LIMIT,
                ]);
                $response->throw();

                $payload = $response->json();
                $results = is_array($payload['results'] ?? null)
                    ? array_values(array_filter($payload['results'], 'is_array'))
                    : $this->extractItems($payload);
                $total = isset($payload['total']) && is_numeric($payload['total'])
                    ? (int) $payload['total']
                    : 0;
            } catch (Throwable $e) {
                $stats['errors']++;
                $this->error("Page {$page} API error: {$e->getMessage()}");
                Log::error('All-products page fetch failed', ['page' => $page, 'error' => $e->getMessage()]);
                break;
            }

            if ($results === []) {
                break;
            }

            $batchFetched = count($results);
            $stats['fetched'] += $batchFetched;

            $beforeUpserted = $stats['products_upserted'];
            $this->processItems($results, 'Uncategorized', self::ALL_PRODUCTS_PAGE_LIMIT, $isDryRun, $stats);
            $pageUpserted = $stats['products_upserted'] - $beforeUpserted;

            $estimatedTotalPages = $total > 0
                ? (int) ceil($total / self::ALL_PRODUCTS_PAGE_LIMIT)
                : ($maxPages > 0 ? $maxPages : $page);

            $this->info(sprintf(
                'Page %d/%d: %d fetched | Upserted: %d',
                $page,
                max($page, $estimatedTotalPages),
                $batchFetched,
                $pageUpserted
            ));

            if ($total > 0 && ($page * self::ALL_PRODUCTS_PAGE_LIMIT) >= $total) {
                break;
            }

            if ($maxPages > 0 && $page >= $maxPages) {
                break;
            }

            $page++;
            usleep(200000);
        }
    }

    /**
     * @param array<string, int> $stats
     * @return array<int, array<string, mixed>>
     */
    private function loadFromFile(string $path, array &$stats): array
    {
        try {
            if (! File::exists($path)) {
                throw new \RuntimeException("File not found: {$path}");
            }

            $decoded = json_decode(File::get($path), true, 512, JSON_THROW_ON_ERROR);
            $items = $this->extractItems($decoded);
            $stats['fetched'] += count($items);

            return $items;
        } catch (Throwable $e) {
            $stats['errors']++;
            $this->error("File load error ({$path}): {$e->getMessage()}");
            Log::error('Supermarket sync file load failed', ['path' => $path, 'error' => $e->getMessage()]);

            return [];
        }
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, int> $stats
     * @return array<int, array<string, mixed>>
     */
    private function fetchFromUrl(string $url, array $query, string $label, array &$stats): array
    {
        try {
            $response = Http::timeout(10)->acceptJson()->get($url, $query);
            $response->throw();

            $items = $this->extractItems($response->json());
            $stats['fetched'] += count($items);

            return $items;
        } catch (Throwable $e) {
            $stats['errors']++;
            $this->error("API error ({$label}): {$e->getMessage()}");
            Log::error('Supermarket API request failed', ['label' => $label, 'url' => $url, 'error' => $e->getMessage()]);

            return [];
        }
    }

    /**
     * Parse top-level array items or wrapped results.
     *
     * @return array<int, array<string, mixed>>
     */
    private function extractItems(mixed $payload): array
    {
        if (! is_array($payload)) {
            return [];
        }

        if (array_is_list($payload)) {
            return array_values(array_filter($payload, 'is_array'));
        }

        foreach (['results', 'data', 'products', 'items'] as $key) {
            if (isset($payload[$key]) && is_array($payload[$key])) {
                return array_values(array_filter($payload[$key], 'is_array'));
            }
        }

        return isset($payload['name']) ? [$payload] : [];
    }

    /**
     * @param array<int, array<string, mixed>> $items
     * @param array<string, int> $stats
     */
    private function processItems(array $items, string $sourceLabel, int $limit, bool $isDryRun, array &$stats): void
    {
        if ($items === []) {
            return;
        }

        $slice = array_slice($items, 0, $limit);
        $fillable = (new Product())->getFillable();
        $hasImageColumn = in_array('image_path', $fillable, true);
        $hasSkuColumn = in_array('sku', $fillable, true);

        if ($isDryRun) {
            $previewed = 0;
            foreach ($slice as $item) {
                $mapped = $this->mapItem($item, $sourceLabel, $hasImageColumn);
                if ($mapped === null) {
                    $stats['skipped']++;
                    continue;
                }

                $previewed++;
                if ($previewed <= 10) {
                    $this->line(sprintf(
                        '  [DRY-RUN] %s | Key: %s | Cat: %s | LKR %.2f | Stock: %d',
                        $mapped['name'],
                        $mapped['key'],
                        $mapped['category_name'],
                        $mapped['price'],
                        $mapped['stock_qty']
                    ));
                }
            }

            return;
        }

        DB::transaction(function () use ($slice, $sourceLabel, $hasImageColumn, $hasSkuColumn, &$stats): void {
            foreach ($slice as $index => $item) {
                try {
                    $mapped = $this->mapItem($item, $sourceLabel, $hasImageColumn);
                    if ($mapped === null) {
                        $stats['skipped']++;
                        continue;
                    }

                    $category = Category::firstOrCreate(
                        ['slug' => $mapped['category_slug']],
                        [
                            'name' => $mapped['category_name'],
                            'is_active' => true,
                        ]
                    );

                    if ($category->wasRecentlyCreated) {
                        $stats['categories_created']++;
                    }

                    $matchKey = $hasSkuColumn ? ['sku' => $mapped['key']] : ['slug' => $mapped['slug']];
                    $existing = Product::query()->where($matchKey)->first();

                    $attributes = [
                        'category_id' => $category->id,
                        'name' => $mapped['name'],
                        'slug' => $mapped['slug'],
                        'price' => $mapped['price'],
                        'stock_qty' => $mapped['stock_qty'],
                        'min_stock_qty' => $existing?->min_stock_qty ?? 5,
                        'is_active' => $existing?->is_active ?? true,
                    ];

                    if ($hasSkuColumn) {
                        $attributes['sku'] = $mapped['key'];
                    }

                    if ($hasImageColumn && $mapped['image_path'] !== null) {
                        $attributes['image_path'] = $mapped['image_path'];
                    }

                    Product::updateOrCreate($matchKey, $attributes);
                    $stats['products_upserted']++;
                } catch (Throwable $e) {
                    $stats['errors']++;
                    $itemName = is_string($item['name'] ?? null) ? $item['name'] : "index:{$index}";
                    $this->error("  Item error ({$itemName}): {$e->getMessage()}");
                    Log::error('Supermarket product upsert failed', [
                        'source' => $sourceLabel,
                        'item' => $itemName,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        });
    }

    /**
     * @param array<string, mixed> $item
     * @return array{
     *     name: string,
     *     slug: string,
     *     key: string,
     *     category_name: string,
     *     category_slug: string,
     *     price: float,
     *     stock_qty: int,
     *     image_path: ?string
     * }|null
     */
    private function mapItem(array $item, string $fallbackLabel, bool $hasImageColumn): ?array
    {
        $rawName = $item['name'] ?? null;
        if (! is_string($rawName) || trim($rawName) === '') {
            return null;
        }
        $name = Str::limit(trim($rawName), 250, '');

        $currency = strtoupper(trim((string) ($item['currency'] ?? '')));
        if ($currency !== 'LKR') {
            return null;
        }

        $price = $this->parsePrice($item['price'] ?? null);
        if ($price === null || $price <= 0) {
            return null;
        }

        $nameSlug = Str::slug($name);
        if ($nameSlug === '') {
            return null;
        }

        $rawSku = $item['sku'] ?? null;
        $rawId = $item['id'] ?? $item['externalId'] ?? null;

        if ((is_string($rawSku) || is_int($rawSku)) && trim((string) $rawSku) !== '') {
            $key = trim((string) $rawSku);
        } elseif ((is_string($rawId) || is_int($rawId)) && trim((string) $rawId) !== '') {
            $key = trim((string) $rawId);
        } else {
            $key = $nameSlug;
        }

        $keySuffix = substr(md5($key), 0, 8);
        $slug = Str::limit($nameSlug, 240, '') . '-' . $keySuffix;

        $categoryPath = $item['categoryPath'] ?? null;
        $firstCategory = is_array($categoryPath) && isset($categoryPath[0]) && is_string($categoryPath[0])
            ? trim($categoryPath[0])
            : '';
        $department = is_string($item['departmentCode'] ?? null) ? trim($item['departmentCode']) : '';

        $categoryName = $firstCategory !== ''
            ? Str::limit($firstCategory, 120, '')
            : ($department !== '' ? Str::title($department) : ($fallbackLabel !== '' ? Str::title($fallbackLabel) : 'Uncategorized'));
        $categorySlug = Str::slug($categoryName) ?: 'uncategorized';

        $stockQty = is_numeric($item['stockInHand'] ?? null)
            ? max(0, (int) $item['stockInHand'])
            : 0;

        $imagePath = null;
        if ($hasImageColumn) {
            foreach (['imageUrl', 'image_url', 'image', 'thumbnail', 'url'] as $imgKey) {
                if (! is_string($item[$imgKey] ?? null)) {
                    continue;
                }
                $candidate = trim($item[$imgKey]);
                if (filter_var($candidate, FILTER_VALIDATE_URL) === false) {
                    continue;
                }
                if ($imgKey === 'url') {
                    $path = (string) parse_url($candidate, PHP_URL_PATH);
                    if (! preg_match('/\.(jpg|jpeg|png|webp|gif|avif)$/i', $path)) {
                        continue;
                    }
                }
                $imagePath = $candidate;
                break;
            }
        }

        return [
            'name' => $name,
            'slug' => $slug,
            'key' => $key,
            'category_name' => $categoryName,
            'category_slug' => $categorySlug,
            'price' => $price,
            'stock_qty' => $stockQty,
            'image_path' => $imagePath,
        ];
    }

    private function parsePrice(mixed $value): ?float
    {
        if (is_int($value) || is_float($value)) {
            return round((float) $value, 2);
        }

        if (is_string($value)) {
            $cleaned = preg_replace('/[^0-9.]/', '', $value);
            if ($cleaned !== null && $cleaned !== '' && is_numeric($cleaned)) {
                return round((float) $cleaned, 2);
            }
        }

        return null;
    }
}
