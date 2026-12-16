<?php
namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function settings()
    {
        if (!\Schema::hasTable('site_settings')) return $this->defaultSettings();
        $row = \DB::table('site_settings')->first();
        return $row ?: $this->defaultSettings();
    }

    private function defaultSettings()
    {
        return (object) [
            'site_name' => 'BuildHome BD', 'tagline' => 'Your Trusted Construction Partner',
            'logo' => 'logo.svg', 'hero_title' => 'Build Your Dream Home with BuildHome BD',
            'hero_subtitle' => 'Premium construction materials, expert engineering, and end-to-end project management across Bangladesh.',
            'hero_image' => 'demo/01_banani_duplex_villa_cover.jpg', 'phone' => '+880 1700-000000',
            'email' => 'info@buildhomebd.com', 'address' => 'House 12, Road 5, Dhanmondi, Dhaka 1209, Bangladesh',
            'website' => 'https://buildhomebd.com', 'facebook' => 'https://facebook.com/buildhomebd',
            'youtube' => 'https://youtube.com/@buildhomebd', 'whatsapp' => '+8801700000000',
            'instagram' => 'https://instagram.com/buildhomebd', 'linkedin' => 'https://linkedin.com/company/buildhomebd',
            'footer_text' => 'BuildHome BD is a leading real estate and construction platform in Bangladesh.',
            'copyright' => '© ' . date('Y') . ' BuildHome BD. All rights reserved.',
        ];
    }
}
