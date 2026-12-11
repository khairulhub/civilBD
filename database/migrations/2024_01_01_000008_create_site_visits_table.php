<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('site_visits', function (Blueprint $table) {
        $table->id();
        $table->string("visit_code")->unique();
        $table->foreignId("quote_request_id")->nullable()->unique()->constrained()->nullOnDelete();
        $table->string("client_name");
        $table->string("client_phone");
        $table->string("client_email")->nullable();
        $table->string("location");
        $table->string("plot_size")->nullable();
        $table->string("building_type")->nullable();
        $table->dateTime("scheduled_date");
        $table->foreignId("engineer_id")->nullable()->constrained("users")->nullOnDelete();
        $table->string("vehicle_type")->nullable();
        $table->decimal("vehicle_fare", 12, 2)->default(0);
        $table->string("fare_paid_by")->default("CLIENT");
        $table->string("status")->default("SCHEDULED");
        $table->json("checklist")->default("{}");
        $table->text("measurements")->nullable();
        $table->string("soil_condition")->nullable();
        $table->string("road_access")->nullable();
        $table->string("utilities")->nullable();
        $table->string("boundary_notes")->nullable();
        $table->text("report")->nullable();
        $table->json("media")->default("[]");
        $table->dateTime("completed_at")->nullable();
        $table->string("created_by")->nullable();
        $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('site_visits'); }
};
