<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('projects', function (Blueprint $table) {
        $table->id();
        $table->string("project_code")->unique();
        $table->string("name");
        $table->foreignId("client_id")->constrained("users");
        $table->string("building_type");
        $table->decimal("area", 10, 2);
        $table->integer("floors")->default(1);
        $table->string("quality_grade")->default("STANDARD");
        $table->string("location");
        $table->decimal("total_estimate", 14, 2);
        $table->decimal("total_paid", 14, 2)->default(0);
        $table->decimal("progress", 5, 2)->default(0);
        $table->date("start_date")->nullable();
        $table->date("expected_end")->nullable();
        $table->date("actual_end")->nullable();
        $table->enum("status", ["planning","active","on_hold","completed","cancelled"])->default("planning");
        $table->string("cover_image")->nullable();
        $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('projects'); }
};
