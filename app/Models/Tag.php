<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use BelongsToBusiness;
    use HasFactory;

    protected $guarded = [];

    public function customers(): BelongsToMany
    {
        return $this->belongsToMany(Customer::class);
    }
}
