<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\DashboardService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        private readonly DashboardService $dashboardService,
    ) {
    }

    public function index(): View
    {
        abort_unless($this->isSuperAdmin(), 403);

        return view('admin.dashboard', [
            'stats' => $this->dashboardService->forSuperAdmin(),
        ]);
    }
}
