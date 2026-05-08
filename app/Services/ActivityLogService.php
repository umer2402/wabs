<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Business;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogService
{
    public function log(
        string $action,
        ?string $description = null,
        ?Business $business = null,
        ?User $user = null,
        array $metadata = [],
        ?Request $request = null,
    ): void {
        $request ??= request();
        $user ??= auth()->user();
        $business ??= $user?->business;

        ActivityLog::create([
            'user_id' => $user?->id,
            'business_id' => $business?->id,
            'action' => $action,
            'description' => $description,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
            'metadata' => $metadata,
        ]);
    }
}
