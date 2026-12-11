<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('site_settings', function (Blueprint $table) {
        $table->string("id")->default("singleton")->primary();
        $table->string("site_name")->default("BuildHome BD");
        $table->string("tagline")->default("Construction & Materials Platform");
        $table->string("logo_url")->nullable();
        $table->string("logo_text")->default("BuildHome BD");
        $table->string("hero_title")->default("Build Your Dream Home with Confidence");
        $table->text("hero_subtitle");
        $table->string("hero_image")->nullable();
        $table->string("phone")->default("+880 1711-111111");
        $table->string("phone2")->nullable();
        $table->string("email")->default("info@buildhome.com");
        $table->string("email2")->nullable();
        $table->string("address")->default("House 12, Road 5, Banani, Dhaka 1213");
        $table->string("website")->default("www.buildhome.com");
        $table->string("facebook")->nullable();
        $table->string("youtube")->nullable();
        $table->string("whatsapp")->nullable();
        $table->string("instagram")->nullable();
        $table->string("linkedin")->nullable();
        $table->text("footer_text");
        $table->string("copyright_text")->default("BuildHome BD. All rights reserved.");
        $table->string("primary_color")->default("#b45309");
        $table->string("currency")->default("BDT");
        $table->timestamp("updated_at")->nullable();
    }); }
    public function down(): void { Schema::dropIfExists('site_settings'); }
};
