<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SettingsController extends Controller
{
    public function index() { $settings = $this->settings(); return view('admin.settings', compact('settings')); }
    public function update(Request $request) {
        $data = $request->validate(['site_name' => ['nullable', 'string', 'max:120'], 'tagline' => ['nullable', 'string', 'max:200'], 'logo' => ['nullable', 'image', 'max:2048'], 'hero_title' => ['nullable', 'string', 'max:300'], 'hero_subtitle' => ['nullable', 'string', 'max:500'], 'hero_image' => ['nullable', 'image', 'max:4096'], 'phone' => ['nullable', 'string', 'max:50'], 'email' => ['nullable', 'email', 'max:150'], 'address' => ['nullable', 'string', 'max:300'], 'website' => ['nullable', 'string', 'max:200'], 'facebook' => ['nullable', 'string', 'max:200'], 'youtube' => ['nullable', 'string', 'max:200'], 'whatsapp' => ['nullable', 'string', 'max:50'], 'instagram' => ['nullable', 'string', 'max:200'], 'linkedin' => ['nullable', 'string', 'max:200'], 'footer_text' => ['nullable', 'string', 'max:1000'], 'copyright' => ['nullable', 'string', 'max:200']]);
        if (!\Schema::hasTable('site_settings')) $this->ensureTable();
        $existing = DB::table('site_settings')->first();
        $logoPath = $existing->logo ?? null; if ($request->hasFile('logo')) $logoPath = $request->file('logo')->store('settings', 'public');
        $heroPath = $existing->hero_image ?? null; if ($request->hasFile('hero_image')) $heroPath = $request->file('hero_image')->store('settings', 'public');
        $payload = ['site_name' => $data['site_name'] ?? 'BuildHome BD', 'tagline' => $data['tagline'] ?? null, 'logo' => $logoPath, 'hero_title' => $data['hero_title'] ?? null, 'hero_subtitle' => $data['hero_subtitle'] ?? null, 'hero_image' => $heroPath, 'phone' => $data['phone'] ?? null, 'email' => $data['email'] ?? null, 'address' => $data['address'] ?? null, 'website' => $data['website'] ?? null, 'facebook' => $data['facebook'] ?? null, 'youtube' => $data['youtube'] ?? null, 'whatsapp' => $data['whatsapp'] ?? null, 'instagram' => $data['instagram'] ?? null, 'linkedin' => $data['linkedin'] ?? null, 'footer_text' => $data['footer_text'] ?? null, 'copyright' => $data['copyright'] ?? null, 'updated_at' => now()];
        if ($existing) DB::table('site_settings')->where('id', $existing->id)->update($payload);
        else { $payload['created_at'] = now(); DB::table('site_settings')->insert($payload); }
        return back()->with('success', 'Site settings saved successfully.');
    }
    private function ensureTable() { \Schema::create('site_settings', function ($table) { $table->id(); $table->string('site_name')->nullable(); $table->string('tagline')->nullable(); $table->string('logo')->nullable(); $table->string('hero_title')->nullable(); $table->text('hero_subtitle')->nullable(); $table->string('hero_image')->nullable(); $table->string('phone')->nullable(); $table->string('email')->nullable(); $table->string('address')->nullable(); $table->string('website')->nullable(); $table->string('facebook')->nullable(); $table->string('youtube')->nullable(); $table->string('whatsapp')->nullable(); $table->string('instagram')->nullable(); $table->string('linkedin')->nullable(); $table->text('footer_text')->nullable(); $table->string('copyright')->nullable(); $table->timestamps(); }); }
}
