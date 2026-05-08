<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory;
    use Notifiable;
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'business_id',
        'name',
        'email',
        'phone',
        'role',
        'status',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function createdOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'created_by');
    }

    public function packedOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'packed_by');
    }

    public function statusHistoryChanges(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class, 'changed_by');
    }

    public function paymentEntries(): HasMany
    {
        return $this->hasMany(Payment::class, 'created_by');
    }

    public function activatedSubscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'activated_by');
    }

    public function approvedSubscriptionPayments(): HasMany
    {
        return $this->hasMany(SubscriptionPayment::class, 'approved_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function loginHistories(): HasMany
    {
        return $this->hasMany(LoginHistory::class);
    }

    public function sentWhatsAppMessages(): HasMany
    {
        return $this->hasMany(WhatsAppMessage::class, 'sent_by');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isBusinessAdmin(): bool
    {
        return $this->role === 'business_admin';
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function canManageOrders(): bool
    {
        return $this->hasRole('super_admin', 'business_admin', 'sales_staff', 'packing_staff');
    }

    public function canManageProducts(): bool
    {
        return $this->hasRole('super_admin', 'business_admin');
    }

    public function canViewReports(): bool
    {
        return $this->hasRole('super_admin', 'business_admin', 'viewer');
    }

    protected function displayRole(): Attribute
    {
        return Attribute::get(fn (): string => config('womt.roles.'.$this->role, ucfirst(str_replace('_', ' ', $this->role))));
    }
}
