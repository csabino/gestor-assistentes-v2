<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OmniResumptionFollowup extends Model
{
    protected $fillable = [
        'assistant_id', 'omni_ticket_id', 'phone_number', 'send_target',
        'contact_name', 'attempts_sent', 'last_activity_at', 'customer_last_message_at',
    ];

    protected $casts = [
        'attempts_sent' => 'integer',
        'last_activity_at' => 'datetime',
        'customer_last_message_at' => 'datetime',
    ];

    public function assistant()
    {
        return $this->belongsTo(Assistant::class);
    }
}
