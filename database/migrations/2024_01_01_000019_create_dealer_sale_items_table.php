<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('dealer_sale_items', function (Blueprint $table) {
        $table->id();
        $table->foreignId("sale_id")->constrained("dealer_sales")->cascadeOnDelete();
        $table->foreignId("product_id")->constrained();
        $table->decimal("quantity", 10, 2);
        $table->decimal("unit_price", 12, 2);
        $table->decimal("dealer_cost", 12, 2);
        $table->decimal("total", 12, 2);
    }); }
    public function down(): void { Schema::dropIfExists('dealer_sale_items'); }
};
