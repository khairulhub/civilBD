<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->string("payment_no")->unique();
        $table->foreignId("user_id")->constrained("users");
        $table->foreignId("project_id")->nullable()->constrained()->nullOnDelete();
        $table->foreignId("order_id")->nullable()->unique()->constrained()->nullOnDelete();
        $table->decimal("amount", 12, 2);
        $table->enum("type", ["order_payment","installment","site_visit_fare","vehicle_fare","delivery_charge","misc_income","misc_expense"])->default("installment");
        $table->string("method")->default("CASH");
        $table->enum("status", ["paid","unpaid"])->default("paid");
        $table->date("due_date")->nullable();
        $table->date("paid_date")->nullable();
        $table->text("notes")->nullable();
        $table->string("attachment")->nullable();
        $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('payments'); }
};
