<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dealer_sales', function (Blueprint $table) {
            if (!Schema::hasColumn('dealer_sales', 'product_id')) {
                $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            }

            if (!Schema::hasColumn('dealer_sales', 'quantity')) {
                $table->integer('quantity')->default(1);
            }

            $table->string('sale_no')->nullable()->change();
            $table->decimal('subtotal', 12, 2)->nullable()->change();
            $table->decimal('dealer_cost', 12, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('dealer_sales', function (Blueprint $table) {
            if (Schema::hasColumn('dealer_sales', 'product_id')) {
                $table->dropForeign(['product_id']);
                $table->dropColumn('product_id');
            }

            if (Schema::hasColumn('dealer_sales', 'quantity')) {
                $table->dropColumn('quantity');
            }

            $table->string('sale_no')->nullable(false)->change();
            $table->decimal('subtotal', 12, 2)->nullable(false)->change();
            $table->decimal('dealer_cost', 12, 2)->nullable(false)->change();
        });
    }
};
