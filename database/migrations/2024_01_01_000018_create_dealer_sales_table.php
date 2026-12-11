<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('dealer_sales', function (Blueprint $table) {
        $table->id();
        $table->string("sale_no")->unique();
        $table->foreignId("dealer_id")->constrained("users");
        $table->string("customer_name");
        $table->string("customer_phone")->nullable();
        $table->decimal("subtotal", 12, 2);
        $table->decimal("dealer_cost", 12, 2);
        $table->decimal("commission", 12, 2);
        $table->decimal("total", 12, 2);
        $table->string("status")->default("COMPLETED");
        $table->string("payment_method")->default("CASH");
        $table->text("notes")->nullable();
        $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('dealer_sales'); }
};
