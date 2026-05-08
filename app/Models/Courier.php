<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Courier extends Model
{
    use BelongsToBusiness;
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function trackingLink(?string $trackingNumber = null): ?string
    {
        $trackingNumber ??= $this->tracking_number ?? null;

        if (! $this->tracking_url || ! $trackingNumber) {
            return null;
        }

        return str_contains($this->tracking_url, '{tracking_number}')
            ? str_replace('{tracking_number}', $trackingNumber, $this->tracking_url)
            : rtrim($this->tracking_url, '/').'/'.$trackingNumber;
    }
}
