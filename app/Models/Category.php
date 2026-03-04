<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Kolom yang diizinkan untuk diisi data
    protected $fillable = ['name', 'slug'];

    // Relasi: Satu Kategori punya banyak Post (Artikel)
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Relasi: Satu Kategori punya banyak Dokumen
    public function documents()
    {
        return $this->hasMany(Document::class);
    }
}