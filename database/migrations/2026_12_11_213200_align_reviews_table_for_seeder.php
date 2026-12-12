<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            if (!Schema::hasColumn('reviews', 'name')) {
                $table->string('name')->nullable();
            }

            if (!Schema::hasColumn('reviews', 'project_id')) {
                $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            }

            $table->foreignId('user_id')->nullable()->change();
            $table->foreignId('product_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            if (Schema::hasColumn('reviews', 'project_id')) {
                $table->dropForeign(['project_id']);
                $table->dropColumn('project_id');
            }

            if (Schema::hasColumn('reviews', 'name')) {
                $table->dropColumn('name');
            }

            $table->foreignId('user_id')->nullable(false)->change();
            $table->foreignId('product_id')->nullable(false)->change();
        });
    }
};
