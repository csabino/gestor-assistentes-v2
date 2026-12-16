<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VoiceCall extends Model
{
    protected $fillable = [
        'assistant_id', 'meta_call_id', 'phone_number', 'send_target', 'contact_name',
        'livekit_room_name', 'status', 'started_at', 'ended_at', 'duration_seconds',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'duration_seconds' => 'integer',
    ];

    public function assistant()
    {
        return $this->belongsTo(Assistant::class);
    }
}
