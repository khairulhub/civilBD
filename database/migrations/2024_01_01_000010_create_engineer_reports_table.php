<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('engineer_reports', function (Blueprint $table) {
        $table->id();
        $table->foreignId("project_id")->nullable()->constrained()->nullOnDelete();
        $table->foreignId("engineer_id")->constrained("users");
        $table->string("stage_id")->nullable();
        $table->string("title");
        $table->text("content");
        $table->decimal("progress", 5, 2)->default(0);
        $table->json("media")->default("[]");
        $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('engineer_reports'); }
};
