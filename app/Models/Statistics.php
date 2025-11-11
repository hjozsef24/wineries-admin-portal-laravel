<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Statistics extends Model
{
    protected $fillable = [
        'user_id',
        'all_guests',
        'hungarian_guests',
        'foreign_guests',
        'guests_from_capital',
        'overnight_guests',
        'hungarian_overnight_guests',
        'foreign_overnight_guests',
        'foreign_sending_markets',
        'is_member_of_wine_route',
        'wine_routes',
        'other_wine_route',
        'domestic_sales',
        'foreign_sales',
        'export_markets',
    ];

    protected $casts = [
        'foreign_sending_markets' => 'array',
        'export_markets' => 'array',
        'is_member_of_wine_route' => 'boolean'
    ];
}
