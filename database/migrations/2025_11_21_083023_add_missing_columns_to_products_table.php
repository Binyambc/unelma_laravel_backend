<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Add sku after price
            if (!Schema::hasColumn('products', 'sku')) {
                $table->string('sku')->after('price');
            }
            // Add highlights after sku
            if (!Schema::hasColumn('products', 'highlights')) {
                $table->text('highlights')->nullable()->after('sku');
            }
            // Add rating after description
            if (!Schema::hasColumn('products', 'rating')) {
                $table->decimal('rating', 2, 1)->nullable()->after('description');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['sku', 'highlights', 'rating']);
        });
    }
};
