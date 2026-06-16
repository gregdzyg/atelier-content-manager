<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactDetail extends Model
{
    protected $fillable = [
    'phone',
    'email',
    'address',
    'instagram_url',
    'facebook_url',
    'tiktok_url',
    'google_maps_url',
    'opening_hours',
    'is_active'
    ];
}
