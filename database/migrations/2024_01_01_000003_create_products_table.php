
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');

            $table->foreignId('category_id')->constrained();

            $table->string('brand')->nullable();
            $table->string('grade')->nullable();
            $table->string('unit');

            $table->decimal('unit_price', 12, 2);
            $table->decimal('old_price', 12, 2)->nullable();

            $table->integer('stock')->default(0);

            // Fixed JSON columns
            $table->json('images')->nullable();
            $table->json('videos')->nullable();

            $table->decimal('rating', 2, 1)->default(0);
            $table->integer('rating_count')->default(0);
            $table->integer('sold')->default(0);

            $table->boolean('active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
