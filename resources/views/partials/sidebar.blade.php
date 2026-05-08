<aside class="sidebar p-3" id="appSidebar">
    <div class="brand">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 bg-white text-primary d-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                <i class="fa-brands fa-whatsapp fs-3"></i>
            </div>
            <div>
                <div class="fw-bold">WhatsApp OMS</div>
                <div class="small text-white-50">Seller SaaS Panel</div>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <div class="small text-uppercase text-white-50 fw-semibold mb-2 px-2">Main</div>
        <nav class="nav flex-column">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="fa-solid fa-chart-line me-2"></i>Dashboard
            </a>

            @if(auth()->user()->hasRole('super_admin', 'business_admin', 'viewer'))
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.sales') }}">
                    <i class="fa-solid fa-chart-pie me-2"></i>Reports
                </a>
            @endif

            @if(auth()->user()->hasRole('super_admin', 'business_admin', 'sales_staff'))
                <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                    <i class="fa-solid fa-users me-2"></i>Customers
                </a>
            @endif

            @if(auth()->user()->hasRole('super_admin', 'business_admin', 'sales_staff', 'packing_staff'))
                <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                    <i class="fa-solid fa-box-open me-2"></i>Orders
                </a>
            @endif
        </nav>
    </div>

    @if(auth()->user()->hasRole('super_admin', 'business_admin'))
        <div class="mt-4">
            <div class="small text-uppercase text-white-50 fw-semibold mb-2 px-2">Business</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('business-profile.*') ? 'active' : '' }}" href="{{ route('business-profile.edit') }}">
                    <i class="fa-solid fa-building me-2"></i>Business Profile
                </a>
                <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                    <i class="fa-solid fa-tags me-2"></i>Categories
                </a>
                <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">
                    <i class="fa-solid fa-box me-2"></i>Products
                </a>
                <a class="nav-link {{ request()->routeIs('couriers.*') ? 'active' : '' }}" href="{{ route('couriers.index') }}">
                    <i class="fa-solid fa-truck-fast me-2"></i>Couriers
                </a>
                <a class="nav-link {{ request()->routeIs('staff.*') ? 'active' : '' }}" href="{{ route('staff.index') }}">
                    <i class="fa-solid fa-user-gear me-2"></i>Staff
                </a>
                <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}" href="{{ route('settings.edit') }}">
                    <i class="fa-solid fa-gear me-2"></i>Settings
                </a>
            </nav>
        </div>
    @endif

    @if(auth()->user()->hasRole('super_admin', 'business_admin', 'sales_staff'))
        <div class="mt-4">
            <div class="small text-uppercase text-white-50 fw-semibold mb-2 px-2">Communication</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('whatsapp-templates.*') ? 'active' : '' }}" href="{{ route('whatsapp-templates.index') }}">
                    <i class="fa-brands fa-whatsapp me-2"></i>Templates
                </a>
                <a class="nav-link {{ request()->routeIs('inbox.*') ? 'active' : '' }}" href="{{ route('inbox.index') }}">
                    <i class="fa-regular fa-comments me-2"></i>Inbox
                </a>
            </nav>
        </div>
    @endif

    @if(auth()->user()->hasRole('super_admin', 'business_admin'))
        <div class="mt-4">
            <div class="small text-uppercase text-white-50 fw-semibold mb-2 px-2">Operations</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('automation-rules.*') ? 'active' : '' }}" href="{{ route('automation-rules.index') }}">
                    <i class="fa-solid fa-wand-magic-sparkles me-2"></i>Automation
                </a>
                <a class="nav-link {{ request()->routeIs('suppliers.*') ? 'active' : '' }}" href="{{ route('suppliers.index') }}">
                    <i class="fa-solid fa-industry me-2"></i>Suppliers
                </a>
                <a class="nav-link {{ request()->routeIs('purchases.*') ? 'active' : '' }}" href="{{ route('purchases.index') }}">
                    <i class="fa-solid fa-cart-flatbed me-2"></i>Purchases
                </a>
                <a class="nav-link {{ request()->routeIs('stock-adjustments.*') ? 'active' : '' }}" href="{{ route('stock-adjustments.index') }}">
                    <i class="fa-solid fa-scale-balanced me-2"></i>Stock Adjustments
                </a>
            </nav>
        </div>
    @endif

    @if(auth()->user()->isSuperAdmin())
        <div class="mt-4">
            <div class="small text-uppercase text-white-50 fw-semibold mb-2 px-2">Platform</div>
            <nav class="nav flex-column">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="fa-solid fa-layer-group me-2"></i>Super Admin
                </a>
                <a class="nav-link {{ request()->routeIs('admin.businesses.*') ? 'active' : '' }}" href="{{ route('admin.businesses.index') }}">
                    <i class="fa-solid fa-city me-2"></i>Businesses
                </a>
                <a class="nav-link {{ request()->routeIs('admin.plans.*') ? 'active' : '' }}" href="{{ route('admin.plans.index') }}">
                    <i class="fa-solid fa-wallet me-2"></i>Plans
                </a>
                <a class="nav-link {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}" href="{{ route('admin.subscriptions.index') }}">
                    <i class="fa-solid fa-file-invoice-dollar me-2"></i>Subscriptions
                </a>
                <a class="nav-link {{ request()->routeIs('admin.subscription-payments.*') ? 'active' : '' }}" href="{{ route('admin.subscription-payments.index') }}">
                    <i class="fa-solid fa-money-check-dollar me-2"></i>Subscription Payments
                </a>
            </nav>
        </div>
    @endif
</aside>
