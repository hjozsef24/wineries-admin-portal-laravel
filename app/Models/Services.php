<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Services extends Model
{
    protected $fillable = [
        'user_id',
        'guided_wine_tasting',
        'meal',
        'cellar_tour',
        'vineyard_tour',
        'own_accomodation',
        'event_venue',
        'bank_card_payment',
        'szep_card_payment',
        'wifi',
        'own_parking',
        'barrier_free',
    ];

    protected $casts = [
        'guided_wine_tasting' => 'array',
        'meal' => 'array',
        'cellar_tour' => 'array',
        'vineyard_tour' => 'array',
        'own_accomodation' => 'array',
        'event_venue' => 'array',
        'bank_card_payment' => 'array',
        'szep_card_payment' => 'array',
        'wifi' => 'array',
        'own_parking' => 'array',
        'barrier_free' => 'array',
    ];
}
