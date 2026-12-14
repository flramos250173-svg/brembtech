<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add payment fields to the existing orders table.
     * Review your current schema first to avoid duplicate columns.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // The method and status fields make payment tracking explicit.
            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method', 30)->default('cod');
            }

            if (!Schema::hasColumn('orders', 'payment_status')) {
                $table->string('payment_status', 30)->default('pending');
            }

            if (!Schema::hasColumn('orders', 'payment_reference')) {
                $table->string('payment_reference', 120)->nullable();
            }

            if (!Schema::hasColumn('orders', 'payment_proof')) {
                $table->string('payment_proof')->nullable();
            }

            if (!Schema::hasColumn('orders', 'payment_rejection_reason')) {
                $table->text('payment_rejection_reason')->nullable();
            }

            if (!Schema::hasColumn('orders', 'buyer_note')) {
                $table->text('buyer_note')->nullable();
            }
        });
    }

    /**
     * Rollback the added columns.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach ([
                'payment_method',
                'payment_status',
                'payment_reference',
                'payment_proof',
                'payment_rejection_reason',
                'buyer_note',
            ] as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
