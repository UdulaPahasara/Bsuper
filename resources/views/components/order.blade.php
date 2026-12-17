@props([
    'orderNumber',
    'status' => 'out_for_delivery',
    'statusLabel' => 'OUT FOR DELIVERY',
    'placedAt',
    'total',
    'paymentText',
    'showProgress' => false,
    'currentStep' => 3,
    'items' => [],
    'moreItemsCount' => 0,
    'footerNote' => '',
    'riderInfo' => null,
    'invoiceUrl' => '#',
    'detailsUrl' => '#',
])

@php
    $badgeClass = match ($status) {
        'delivered' => 'bsuper-order-badge--delivered',
        'cancelled' => 'bsuper-order-badge--cancelled',
        default => 'bsuper-order-badge--transit',
    };

    $steps = [
        1 => 'Order Placed',
        2 => 'Packed',
        3 => 'Out for Delivery',
        4 => 'Delivered',
    ];
@endphp

<article
    class="bsuper-order-card"
    data-status="{{ $status }}"
    data-search="{{ strtolower($orderNumber . ' ' . collect($items)->pluck('name')->implode(' ')) }}"
>
    {{-- Order ID & Totals Header --}}
    <div class="bsuper-order-header">
        <div class="bsuper-order-id-block">
            <div class="bsuper-order-id-row">
                <span class="bsuper-order-id">Order ID: {{ $orderNumber }}</span>
                <span class="bsuper-order-badge {{ $badgeClass }}">
                    @if ($status === 'delivered')
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    @elseif ($status === 'cancelled')
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    @else
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="1" y="3" width="15" height="13"></rect>
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                            <circle cx="5.5" cy="18.5" r="2.5"></circle>
                            <circle cx="18.5" cy="18.5" r="2.5"></circle>
                        </svg>
                    @endif
                    <span>{{ strtoupper($statusLabel) }}</span>
                </span>
            </div>
            <p class="bsuper-order-meta">Placed: {{ $placedAt }}</p>
        </div>

        <div class="bsuper-order-total-block">
            <span class="bsuper-order-total">Total: Rs. {{ number_format((float) $total, 2) }}</span>
            <p class="bsuper-order-meta">{{ $paymentText }}</p>
        </div>
    </div>

    {{-- Delivery Progress Strip --}}
    @if ($showProgress)
        <div class="bsuper-delivery-box">
            <div class="bsuper-delivery-top">
                <span class="bsuper-delivery-title">DELIVERY PROGRESS</span>
                <span class="bsuper-delivery-step-count">Step {{ $currentStep }} of 4</span>
            </div>

            <div class="bsuper-delivery-steps">
                @foreach ($steps as $stepNumber => $stepLabel)
                    @php
                        $isDone = $stepNumber < $currentStep;
                        $isCurrent = $stepNumber === $currentStep;
                    @endphp
                    <div class="bsuper-step {{ $isDone ? 'is-done' : ($isCurrent ? 'is-current' : 'is-pending') }}">
                        <span class="bsuper-step-dot" aria-hidden="true">
                            @if ($isDone)
                                &#10003;
                            @elseif ($isCurrent)
                                &#9679;
                            @else
                                &#9633;
                            @endif
                        </span>
                        <div class="bsuper-step-text">
                            <span class="bsuper-step-label">{{ $stepLabel }}</span>
                            @if ($isCurrent && $stepNumber === 3)
                                <span class="bsuper-step-sub">In Transit</span>
                            @endif
                        </div>
                    </div>
                    @if ($stepNumber < 4)
                        <div class="bsuper-step-line {{ $isDone ? 'is-done' : '' }}"></div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    {{-- Product Tiles Row --}}
    <div class="bsuper-order-items">
        @foreach ($items as $item)
            <div class="bsuper-order-item-tile">
                <div class="bsuper-order-thumb-wrap">
                    <img
                        src="{{ asset($item['image']) }}"
                        alt="{{ $item['name'] }}"
                        class="bsuper-order-thumb"
                    >
                    @if (!empty($item['qty']))
                        <span class="bsuper-order-qty-badge">&times;{{ $item['qty'] }}</span>
                    @endif
                </div>
                <span class="bsuper-order-item-name">{{ $item['name'] }}</span>
            </div>
        @endforeach

        @if ($moreItemsCount > 0)
            <div class="bsuper-order-more-tile">
                <span class="bsuper-order-more-dots">&bull;&bull;&bull;</span>
                <span class="bsuper-order-more-text">+{{ $moreItemsCount }} more {{ $moreItemsCount === 1 ? 'item' : 'items' }}</span>
            </div>
        @endif
    </div>

    {{-- Estimate & Actions Footer --}}
    <div class="bsuper-order-footer">
        <div class="bsuper-order-estimate">
            @if ($status === 'delivered')
                <span class="bsuper-estimate-check">&#10003;</span>
                <span class="bsuper-estimate-text is-delivered">{{ $footerNote }}</span>
            @else
                <span class="bsuper-estimate-clock">&#9201;</span>
                <span class="bsuper-estimate-text is-transit">{{ $footerNote }}</span>
                @if ($riderInfo)
                    <span class="bsuper-rider-text">&bull; {{ $riderInfo }}</span>
                @endif
            @endif
        </div>

        <div class="bsuper-order-actions">
            <a href="{{ $invoiceUrl }}" class="bsuper-btn-invoice">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="16" y1="13" x2="8" y2="13"></line>
                    <line x1="16" y1="17" x2="8" y2="17"></line>
                </svg>
                <span>View Invoice</span>
            </a>

            <a href="{{ $detailsUrl }}" class="bsuper-btn-details">
                <span>View Details</span>
                <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</article>

