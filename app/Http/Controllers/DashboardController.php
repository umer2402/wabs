<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use App\Services\SubscriptionService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService,
        private readonly SubscriptionService $subscriptionService,
    ) {
    }

    public function index(): View
    {
        if ($this->isSuperAdmin()) {
            return view('admin.dashboard', [
                'stats' => $this->dashboardService->forSuperAdmin(),
            ]);
        }

        $business = $this->business();

        return view('dashboard.index', [
            'business' => $business,
            'subscription' => $this->subscriptionService->current($business),
            'stats' => $this->dashboardService->forBusiness($business),
        ]);
    }
}
