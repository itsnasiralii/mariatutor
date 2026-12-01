<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table): void {
            $table->unique('request_id', 'uq_reviews_request');
            $table->index(['tutor_id', 'status'], 'idx_reviews_tutor_status');
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table): void {
            $table->dropUnique('uq_reviews_request');
            $table->dropIndex('idx_reviews_tutor_status');
        });
    }
};
