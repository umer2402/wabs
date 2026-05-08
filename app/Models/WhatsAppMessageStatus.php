<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppMessageStatus extends Model
{
    use HasFactory;

    protected $table = 'whatsapp_message_statuses';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'status_at' => 'datetime',
        ];
    }

    public function whatsappMessage(): BelongsTo
    {
        return $this->belongsTo(WhatsAppMessage::class);
    }
}
