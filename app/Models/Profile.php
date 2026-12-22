<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'brand_name',
        'headline',
        'bio',
        'about',
        'location',
        'email',
        'phone',
        'github',
        'linkedin',
        'instagram',
        'tiktok',
        'spotify_url',
        'photo',
    ];
}
