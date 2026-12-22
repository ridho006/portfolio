<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'message',
        'avatar',
        'likes_count',
        'admin_liked',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'likes_count' => 'integer',
            'admin_liked' => 'boolean',
        ];
    }

    public function likes(): HasMany
    {
        return $this->hasMany(CommentLike::class);
    }
}
