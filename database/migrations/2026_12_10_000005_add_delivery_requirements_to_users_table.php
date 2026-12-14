<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('delivery_id_document_path')->nullable()->after('last_seen_at');
            $table->string('delivery_license_document_path')->nullable()->after('delivery_id_document_path');
            $table->string('delivery_requirements_status')->default('not_submitted')->after('delivery_license_document_path');
            $table->text('delivery_requirements_note')->nullable()->after('delivery_requirements_status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'delivery_id_document_path',
                'delivery_license_document_path',
                'delivery_requirements_status',
                'delivery_requirements_note',
            ]);
        });
    }
};
