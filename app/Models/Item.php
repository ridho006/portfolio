<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['type', 'title', 'subtitle', 'period', 'description', 'link', 'file', 'sort'];
}
