<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('project_stages', function (Blueprint $table) {
        $table->id();
        $table->foreignId("project_id")->constrained()->cascadeOnDelete();
        $table->string("name");
        $table->integer("order");
        $table->string("floor")->nullable();
        $table->enum("status", ["not_started","in_progress","done","delayed"])->default("not_started");
        $table->decimal("progress", 5, 2)->default(0);
        $table->decimal("planned_cost", 12, 2)->default(0);
        $table->decimal("actual_cost", 12, 2)->default(0);
        $table->date("planned_start")->nullable();
        $table->date("planned_end")->nullable();
        $table->date("actual_start")->nullable();
        $table->date("actual_end")->nullable();
        $table->text("notes")->nullable();
        $table->string("assigned_to")->nullable();
        $table->json("media")->default("[]");
        $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('project_stages'); }
};
