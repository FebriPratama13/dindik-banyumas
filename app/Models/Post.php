<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug', 'content', 'image_path', 'status'
    ];

    // Relasi: Post ini milik Kategori apa?
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Post ini ditulis oleh User siapa?
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}