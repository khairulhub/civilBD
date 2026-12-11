<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('quote_requests', function (Blueprint $table) {
        $table->id();
        $table->string("request_number")->unique();
        $table->foreignId("user_id")->constrained("users");
        $table->string("location");
        $table->string("plot_size");
        $table->string("building_type");
        $table->integer("floors")->default(1);
        $table->string("budget")->nullable();
        $table->string("quality_grade")->default("STANDARD");
        $table->text("notes")->nullable();
        $table->enum("status", ["requested","quote_sent","client_confirmed","visit_scheduled","visit_done","estimate_finalized","project_started","cancelled"])->default("requested");
        $table->decimal("quoted_amount", 14, 2)->nullable();
        $table->foreignId("project_id")->nullable()->constrained()->nullOnDelete();
        $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('quote_requests'); }
};
