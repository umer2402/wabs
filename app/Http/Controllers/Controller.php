<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

abstract class Controller
{
    use AuthorizesRequests;
    use ValidatesRequests;

    protected function user(): ?User
    {
        return auth()->user();
    }

    protected function business(): Business
    {
        $business = request()->attributes->get('currentBusiness') ?? $this->user()?->business;

        abort_unless($business instanceof Business, 404, 'Business context is not available.');

        return $business;
    }

    protected function isSuperAdmin(): bool
    {
        return (bool) $this->user()?->isSuperAdmin();
    }

    protected function ensureBusinessOwnership(Model $model): void
    {
        if ($this->isSuperAdmin()) {
            return;
        }

        abort_unless(
            (int) data_get($model, 'business_id') === (int) $this->business()->id,
            404,
            'Record not found.'
        );
    }
}
