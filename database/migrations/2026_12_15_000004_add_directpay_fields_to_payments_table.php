<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->nullable()
                ->after('order_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('gateway', 50)->default('directpay')->after('user_id');
            $table->string('transaction_reference')->unique()->nullable()->after('gateway');
            $table->string('currency', 10)->default('LKR')->after('amount');
            $table->timestamp('paid_at')->nullable()->after('status');
            $table->json('payload')->nullable()->after('paid_at');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropUnique(['transaction_reference']);
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['gateway', 'transaction_reference', 'currency', 'paid_at', 'payload']);
        });
    }
};

