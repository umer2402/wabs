<?php

namespace App\Models;

use App\Models\Concerns\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WhatsAppTemplate extends Model
{
    use BelongsToBusiness;
    use HasFactory;
    use SoftDeletes;

    protected $table = 'whatsapp_templates';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'variables' => 'array',
            'is_default' => 'boolean',
        ];
    }

    public function messages(): HasMany
    {
        return $this->hasMany(WhatsAppMessage::class, 'template_id');
    }

    public function automationRules(): HasMany
    {
        return $this->hasMany(AutomationRule::class, 'template_id');
    }
}
