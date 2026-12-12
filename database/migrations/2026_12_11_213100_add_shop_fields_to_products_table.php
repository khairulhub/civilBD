<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'price')) {
                $table->decimal('price', 12, 2)->default(0);
            }

            if (!Schema::hasColumn('products', 'discount')) {
                $table->decimal('discount', 5, 2)->default(0);
            }

            if (!Schema::hasColumn('products', 'sku')) {
                $table->string('sku')->nullable();
            }

            if (!Schema::hasColumn('products', 'image')) {
                $table->string('image')->nullable();
            }

            if (!Schema::hasColumn('products', 'is_featured')) {
                $table->boolean('is_featured')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = ['price', 'discount', 'sku', 'image', 'is_featured'];
            $existing = array_values(array_filter(
                $columns,
                fn (string $column): bool => Schema::hasColumn('products', $column)
            ));

            if ($existing !== []) {
                $table->dropColumn($existing);
            }
        });
    }
};
