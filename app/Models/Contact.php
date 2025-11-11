<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'user_id',
        'contact_name',
        'mobile_phone',
        'landline_phone',
        'email',
        'website',
        'facebook',
        'instagram',
        'mtu_contact_name',
        'mtu_mobile_phone',
        'mtu_landline_phone',
        'mtu_email'
    ];
}
