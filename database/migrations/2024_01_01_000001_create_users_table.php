<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string("name");
        $table->string("email")->unique();
        $table->string("phone")->nullable();
        $table->string("password");
        $table->enum("role", ["visitor","customer","client","engineer","admin","dealer"])->default("visitor");
        $table->string("avatar")->nullable();
        $table->string("address")->nullable();
        //$table->json("permissions")->default("[]");
         $table->json('permissions')->nullable();
        $table->boolean("active")->default(true);
        $table->rememberToken();
        $table->timestamps();
    }); }
    public function down(): void { Schema::dropIfExists('users'); }
};
