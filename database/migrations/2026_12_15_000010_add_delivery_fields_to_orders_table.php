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
            $table->string('delivery_person_name')->nullable()->after('delivery_person_id');
            $table->string('delivery_person_phone', 30)->nullable()->after('delivery_person_name');
            $table->timestamp('delivered_at')->nullable()->after('notes');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['delivery_person_name', 'delivery_person_phone', 'delivered_at']);
        });
    }
};

