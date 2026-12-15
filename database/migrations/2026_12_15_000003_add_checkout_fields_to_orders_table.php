<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('delivery_slot_id')
                ->nullable()
                ->after('user_id')
                ->constrained('delivery_slots')
                ->nullOnDelete();
            $table->foreignId('promo_code_id')
                ->nullable()
                ->after('delivery_slot_id')
                ->constrained('promo_codes')
                ->nullOnDelete();
            $table->string('payment_method', 50)->default('cod')->after('status');
            $table->text('notes')->nullable()->after('delivery_person_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('delivery_slot_id');
            $table->dropConstrainedForeignId('promo_code_id');
            $table->dropColumn(['payment_method', 'notes']);
        });
    }
};

