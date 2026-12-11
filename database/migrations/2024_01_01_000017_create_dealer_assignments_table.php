<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('dealer_assignments', function (Blueprint $table) {
        $table->id();
        $table->foreignId("dealer_id")->constrained("users")->cascadeOnDelete();
        $table->foreignId("product_id")->constrained();
        $table->decimal("dealer_price", 12, 2);
        $table->decimal("commission_pct", 5, 2)->default(0);
        $table->boolean("active")->default(true);
        $table->timestamps();
        $table->unique(["dealer_id", "product_id"]);
    }); }
    public function down(): void { Schema::dropIfExists('dealer_assignments'); }
};
