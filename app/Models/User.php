<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Notifications\CustomResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'winery_name',
        'email',
        'password',
        'is_finalized',
        'is_approved',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPassword($token));
    }

    public function basicData()
    {
        return $this->hasOne(BasicData::class, 'user_id');
    }

    public function location()
    {
        return $this->hasOne(Location::class, 'user_id');
    }

    public function contact()
    {
        return $this->hasOne(Contact::class, 'user_id');
    }

    public function statistics()
    {
        return $this->hasOne(Statistics::class, 'user_id');
    }

    public function openingHours()
    {
        return $this->hasOne(OpeningHours::class, 'user_id');
    }

    public function services()
    {
        return $this->hasOne(Services::class, 'user_id');
    }
}
