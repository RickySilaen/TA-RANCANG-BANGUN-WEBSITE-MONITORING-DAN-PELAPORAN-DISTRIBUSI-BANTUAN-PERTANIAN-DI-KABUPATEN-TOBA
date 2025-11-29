<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Newsletter extends Model
{
    use HasFactory;

    protected $fillable = [
        'email',
        'nama',
        'status',
        'subscribed_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'subscribed_at' => 'datetime',
    ];

    /**
     * Relasi: Newsletter dibuat oleh user
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi: Newsletter terakhir diupdate oleh user
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
