<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Comment extends Model
{
    use HasFactory;

    protected $fillable = [
        'content',
        'comment',
        'body',
        'message',
        'posts_id',
        'users_id',
    ];

    public static function bodyColumn(): string
    {
        foreach (['content', 'comment', 'body', 'message'] as $column) {
            if (Schema::hasColumn('comments', $column)) {
                return $column;
            }
        }

        return 'content';
    }

    public function getContentAttribute($value): ?string
    {
        if ($value !== null) {
            return $value;
        }

        foreach (['comment', 'body', 'message'] as $column) {
            if (array_key_exists($column, $this->attributes) && $this->attributes[$column] !== null) {
                return $this->attributes[$column];
            }
        }

        return null;
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class, 'posts_id');
    }
}
