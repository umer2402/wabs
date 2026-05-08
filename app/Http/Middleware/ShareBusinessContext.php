<?php

namespace App\Http\Middleware;

use App\Models\Business;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class ShareBusinessContext
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $business = null;

        if ($user) {
            $business = $user->business;

            if (! $business && $user->isSuperAdmin()) {
                $business = Business::query()->where('status', 'active')->first();
            }
        }

        if ($business) {
            $business->loadMissing('settings', 'currentSubscription.plan', 'apiSetting');
            $request->attributes->set('currentBusiness', $business);
            app()->instance('currentBusiness', $business);
        }

        View::share('currentBusiness', $business);
        View::share('currentSubscription', $business?->currentSubscription);
        View::share('appConfig', config('womt'));

        return $next($request);
    }
}
