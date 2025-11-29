<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Berita extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'kategori',
        'konten',
        'gambar',
        'penulis',
        'status',
        'tanggal_publikasi',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_publikasi' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        // Generate slug otomatis
        static::creating(function ($berita) {
            if (empty($berita->slug)) {
                $berita->slug = Str::slug($berita->judul);
            }

            // Set created_by otomatis
            if (auth()->check()) {
                $berita->created_by = auth()->id();
            }
        });

        static::updating(function ($berita) {
            if ($berita->isDirty('judul') && empty($berita->slug)) {
                $berita->slug = Str::slug($berita->judul);
            }

            // Set updated_by otomatis
            if (auth()->check()) {
                $berita->updated_by = auth()->id();
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
