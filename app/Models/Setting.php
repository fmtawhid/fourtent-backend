<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_name',
        'site_tagline',
        'site_logo',
        'site_favicon',
        'email',
        'phone',
        'phone_2',
        'address',
        'facebook',
        'instagram',
        'twitter',
        'linkedin',
        'youtube',
        'tiktok',
        'whatsapp',
        'telegram',
        'footer_text',
        'copyright_text',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'google_map',
        'google_analytics',
    ];

    /**
     * Get or create the settings record
     */
    public static function getSetting()
    {
        return self::first() ?? self::create();
    }
}
