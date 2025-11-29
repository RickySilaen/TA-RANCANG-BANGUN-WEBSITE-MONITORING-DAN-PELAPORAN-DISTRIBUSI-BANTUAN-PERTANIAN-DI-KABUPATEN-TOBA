<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScheduledNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'notifiable_type',
        'notifiable_id',
        'data',
        'send_at',
        'sent',
        'sent_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'data' => 'array',
        'send_at' => 'datetime',
        'sent_at' => 'datetime',
        'sent' => 'boolean',
    ];

    /**
     * Polymorphic relationship: belongs to any model
     */
    public function notifiable()
    {
        return $this->morphTo();
    }

    /**
     * User that scheduled the notification
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * User that updated the schedule
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
