@extends('layouts.app')

@section('content')
    <div class="page-title mb-3">My Profile</div>
    <div class="card card-soft">
        <div class="card-body p-4">
            <form action="{{ route('profile.update') }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-6">
                    <label class="form-label">Name</label>
                    <input class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input class="form-control" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input class="form-control" name="phone" value="{{ old('phone', $user->phone) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Role</label>
                    <input class="form-control" value="{{ $user->display_role }}" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">New Password</label>
                    <input class="form-control" name="password" type="password">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm Password</label>
                    <input class="form-control" name="password_confirmation" type="password">
                </div>
                <div class="col-12">
                    <button class="btn text-white" style="background: #008283;" type="submit">Update Profile</button>
                </div>
            </form>
        </div>
    </div>
@endsection
