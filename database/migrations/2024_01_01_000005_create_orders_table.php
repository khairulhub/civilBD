<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string("order_number")->unique();
        $table->foreignId("user_id")->constrained("users");
        $table->decimal("subtotal", 12, 2);
        $table->decimal("delivery_charge", 12, 2);
        $table->decimal("total", 12, 2);
        $table->enum("status", ["pending","confirmed","processing","dispatched","delivered","cancelled"])->default("pending");
        $table->string("delivery_address");
        $table->string("delivery_note")->nullable();
        $table->string("vehicle_type")->nullable();
        $table->string("payment_method")->default("COD");
        $table->enum("payment_status", ["unpaid","partial","paid","refunded"])->default("unpaid");
        $table->foreignId("project_id")->nullable()->constrained("projects")->nullOnDelete();
        $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('orders'); }
};
