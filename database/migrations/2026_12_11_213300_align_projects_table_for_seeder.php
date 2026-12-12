<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'title')) {
                $table->string('title')->nullable();
            }

            if (!Schema::hasColumn('projects', 'slug')) {
                $table->string('slug')->nullable()->unique();
            }

            if (!Schema::hasColumn('projects', 'type')) {
                $table->string('type')->default('residential');
            }

            if (!Schema::hasColumn('projects', 'engineer_id')) {
                $table->foreignId('engineer_id')->nullable()->constrained('users')->nullOnDelete();
            }

            if (!Schema::hasColumn('projects', 'area_sqft')) {
                $table->decimal('area_sqft', 12, 2)->default(0);
            }

            if (!Schema::hasColumn('projects', 'bedrooms')) {
                $table->integer('bedrooms')->default(0);
            }

            if (!Schema::hasColumn('projects', 'bathrooms')) {
                $table->integer('bathrooms')->default(0);
            }

            if (!Schema::hasColumn('projects', 'duration')) {
                $table->string('duration')->nullable();
            }

            if (!Schema::hasColumn('projects', 'cost')) {
                $table->decimal('cost', 14, 2)->default(0);
            }

            if (!Schema::hasColumn('projects', 'description')) {
                $table->text('description')->nullable();
            }

            if (!Schema::hasColumn('projects', 'image')) {
                $table->string('image')->nullable();
            }

            if (!Schema::hasColumn('projects', 'is_featured')) {
                $table->boolean('is_featured')->default(false);
            }

            $table->string('project_code')->nullable()->change();
            $table->string('name')->nullable()->change();
            $table->string('building_type')->nullable()->change();
            $table->decimal('area', 10, 2)->nullable()->change();
            $table->string('location')->nullable()->change();
            $table->decimal('total_estimate', 14, 2)->nullable()->change();
            $table->string('status')->default('planning')->change();
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (Schema::hasColumn('projects', 'engineer_id')) {
                $table->dropForeign(['engineer_id']);
            }

            $columns = [
                'title',
                'slug',
                'type',
                'engineer_id',
                'area_sqft',
                'bedrooms',
                'bathrooms',
                'duration',
                'cost',
                'description',
                'image',
                'is_featured',
            ];

            $existing = array_values(array_filter(
                $columns,
                fn (string $column): bool => Schema::hasColumn('projects', $column)
            ));

            if ($existing !== []) {
                $table->dropColumn($existing);
            }

            $table->string('project_code')->nullable(false)->change();
            $table->string('name')->nullable(false)->change();
            $table->string('building_type')->nullable(false)->change();
            $table->decimal('area', 10, 2)->nullable(false)->change();
            $table->string('location')->nullable(false)->change();
            $table->decimal('total_estimate', 14, 2)->nullable(false)->change();
            $table->enum('status', ['planning', 'active', 'on_hold', 'completed', 'cancelled'])
                ->default('planning')
                ->change();
        });
    }
};
