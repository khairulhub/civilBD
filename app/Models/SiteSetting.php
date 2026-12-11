<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    use HasFactory;
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;
    public const CREATED_AT = null;
    protected $fillable = ['id', 'site_name', 'tagline', 'logo_url', 'logo_text', 'hero_title', 'hero_subtitle', 'hero_image', 'phone', 'phone2', 'email', 'email2', 'address', 'website', 'facebook', 'youtube', 'whatsapp', 'instagram', 'linkedin', 'footer_text', 'copyright_text', 'primary_color', 'currency'];
    protected $casts = ['updated_at' => 'datetime'];
    public const CACHE_KEY = 'site_settings:singleton';

    public static function singleton(): self {
        return Cache::rememberForever(static::CACHE_KEY, function () {
            return static::firstOrCreate(['id' => 'singleton'], ['site_name' => 'BuildHome BD']);
        });
    }
    public static function updateSettings(array $data): self {
        $settings = static::singleton();
        $settings->fill($data)->save();
        Cache::forget(static::CACHE_KEY);
        return $settings->fresh();
    }
    public static function flushCache(): void { Cache::forget(static::CACHE_KEY); }
    protected static function booted(): void {
        static::saved(function () { Cache::forget(static::CACHE_KEY); });
        static::deleted(function () { Cache::forget(static::CACHE_KEY); });
    }
}
