<?php

use App\Models\BrandProduct;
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
        Schema::table('category_products', function (Blueprint $table) {
            if (!Schema::hasColumn('category_products', 'brand_product_id')) {
                $table->foreignIdFor(BrandProduct::class, 'brand_product_id')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('category_products', function (Blueprint $table) {
            if (Schema::hasColumn('category_products', 'brand_product_id')) {
                $table->dropColumn('brand_product_id');
            }
        });
    }
};
