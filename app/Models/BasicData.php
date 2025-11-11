<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BasicData extends Model
{
    protected $fillable = [
        'user_id',
        'company',
        'oenologist',
        'winery_hu',
        'winery_en',
        'established',
        'annual_products',
        'plantations_size',
        'cultivation_certificate',
        'introduction_hu',
        'introduction_en',
        'video_url',
        'logo',
        'thumbnail',
        'gallery',
        'selected_wines',
        'cultivation_methods'
    ];

    protected $casts = [
        'gallery' => 'array',
        'selected_wines' => 'array',
        'cultivation_methods' => 'array',
    ];
}
