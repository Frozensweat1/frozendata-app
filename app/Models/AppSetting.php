<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AppSetting extends Model
{
    protected $fillable = [
        'app_name',
        'logo_path',
        'currency',
        'slogan',
        'customer_care_contact',
        'support_email',
        'whatsapp',
        'website',
        'facebook_url',
        'instagram_url',
        'x_url',
        'tiktok_url',
        'linkedin_url',
        'description',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('app_settings.current'));
        static::deleted(fn () => Cache::forget('app_settings.current'));
    }

    public static function current(): ?self
    {
        return Cache::remember('app_settings.current', now()->addMinutes(10), function (): ?self {
            return self::query()->first();
        });
    }
}
