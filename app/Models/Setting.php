<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $timestamps = false;
    public $incrementing = false;
    protected $primaryKey = 'key';
    protected $keyType = 'string';
    protected $fillable = ['key', 'value'];

    /** Contact details and WhatsApp popup options; anything not saved yet falls back to these. */
    public const DEFAULTS = [
        'email' => 'info@risodev.com',
        'phone' => '+91 8840981098',
        'whatsapp' => '918840981098',
        'location' => 'Faridabad, Haryana, India',
        'hours' => 'Mon–Sat, 10 AM – 7 PM',
        'linkedin' => 'https://www.linkedin.com/company/risodev/',
        'instagram' => 'https://www.instagram.com/risodev.solution/',
        'wa_popup_enabled' => '1',
        'wa_popup_delay' => '8',
        'wa_popup_message' => 'Hi 👋 Have a software, website or app idea? Message us on WhatsApp for a free consultation.',
    ];

    public static function all_values(): array
    {
        return array_merge(self::DEFAULTS, static::query()->pluck('value', 'key')->all());
    }
}
