<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('material_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId("project_id")->constrained();
        $table->foreignId("product_id")->constrained();
        $table->decimal("quantity", 10, 2);
        $table->string("unit");
        $table->decimal("unit_cost", 12, 2);
        $table->decimal("total_cost", 12, 2);
        $table->string("type")->default("PURCHASED");
        $table->text("notes")->nullable();
        $table->json("media")->default("[]");
        $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('material_logs'); }
};
