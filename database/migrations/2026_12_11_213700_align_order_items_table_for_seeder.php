<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'name')) {
                $table->string('name')->nullable();
            }

            if (!Schema::hasColumn('order_items', 'price')) {
                $table->decimal('price', 12, 2)->default(0);
            }

            if (!Schema::hasColumn('order_items', 'subtotal')) {
                $table->decimal('subtotal', 14, 2)->default(0);
            }

            if (!Schema::hasColumn('order_items', 'created_at')) {
                $table->timestamps();
            }

            $table->decimal('unit_price', 12, 2)->nullable()->change();
            $table->decimal('total', 12, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            foreach (['name', 'price', 'subtotal', 'created_at', 'updated_at'] as $column) {
                if (Schema::hasColumn('order_items', $column)) {
                    $table->dropColumn($column);
                }
            }

            $table->decimal('unit_price', 12, 2)->nullable(false)->change();
            $table->decimal('total', 12, 2)->nullable(false)->change();
        });
    }
};
