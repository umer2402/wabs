@extends('layouts.auth')

@section('content')
    <div class="card auth-card">
        <div class="card-body p-4 p-lg-5">
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center justify-content-center rounded-4 text-white mb-3" style="width: 72px; height: 72px; background: #008283;">
                    <i class="fa-brands fa-whatsapp fs-2"></i>
                </div>
                <h1 class="h4 fw-bold mb-1">Welcome back</h1>
                <p class="text-muted mb-0">Sign in to manage orders, invoices, stock, and WhatsApp workflows.</p>
            </div>

            @include('partials.flash')

            <form action="{{ route('login.store') }}" method="POST" class="d-grid gap-3">
                @csrf
                <div>
                    <label class="form-label">Email</label>
                    <input class="form-control form-control-lg" name="email" type="email" value="{{ old('email', 'admin@example.com') }}" required>
                </div>
                <div>
                    <label class="form-label">Password</label>
                    <input class="form-control form-control-lg" name="password" type="password" value="password" required>
                </div>
                <div class="form-check">
                    <input class="form-check-input" id="remember" name="remember" type="checkbox" value="1">
                    <label class="form-check-label" for="remember">Keep me signed in</label>
                </div>
                <button class="btn btn-lg text-white" style="background: #008283;" type="submit">Login</button>
            </form>
        </div>
    </div>
@endsection
