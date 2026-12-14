<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('cancellation_status', 20)->nullable()->after('status');
            $table->text('seller_rejection_reason')->nullable()->after('cancellation_status');
            $table->text('cancellation_reason')->nullable()->after('cancellation_status');
            $table->text('cancellation_response')->nullable()->after('cancellation_reason');
            $table->timestamp('cancellation_requested_at')->nullable()->after('cancellation_response');
            $table->timestamp('cancellation_reviewed_at')->nullable()->after('cancellation_requested_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'cancellation_status',
                'seller_rejection_reason',
                'cancellation_reason',
                'cancellation_response',
                'cancellation_requested_at',
                'cancellation_reviewed_at',
            ]);
        });
    }
};
