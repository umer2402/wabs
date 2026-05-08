<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Subscription extends Model
{
    use BelongsToBusiness;
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function activatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'activated_by');
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && $this->end_date instanceof Carbon && $this->end_date->endOfDay()->isFuture();
    }

    public function orderLimit(): ?int
    {
        return $this->order_limit_override ?? $this->plan?->order_limit;
    }

    public function productLimit(): ?int
    {
        return $this->product_limit_override ?? $this->plan?->product_limit;
    }

    public function userLimit(): ?int
    {
        return $this->user_limit_override ?? $this->plan?->user_limit;
    }

    public function whatsappMessageLimit(): ?int
    {
        return $this->whatsapp_message_limit_override ?? $this->plan?->whatsapp_message_limit;
    }
}
