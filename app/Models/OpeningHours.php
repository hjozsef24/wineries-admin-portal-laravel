<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpeningHours extends Model
{
    protected $fillable = [
        'user_id',
        'temporarily_closed',
        'occasional_only',
        'languages',
        'other_language',
        'is_seasonal',
        'main_season',
        'opening_hours_season',
        'out_of_season',
        'opening_hours_out_of_season',
        'is_registration_advanced',
        'comment_hu',
        'comment_en'
    ];

    protected $casts = [
        'temporarily_closed' => 'boolean',
        'occasional_only' => 'boolean',
        'languages' => 'array',
        'main_season' => 'array',
        'opening_hours_season' => 'array',
        'out_of_season' => 'array',
        'opening_hours_out_of_season' => 'array',
        'is_seasonal' => 'boolean',
        'is_registration_advanced' => 'boolean',
    ];
}
