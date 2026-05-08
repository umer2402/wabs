@extends('layouts.app')

@section('content')
    <div class="page-title mb-3">Business Profile</div>
    <div class="card card-soft">
        <div class="card-body p-4">
            <form action="{{ route('business-profile.update') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-6">
                    <label class="form-label">Business Name</label>
                    <input class="form-control" name="business_name" value="{{ old('business_name', $business->business_name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Owner Name</label>
                    <input class="form-control" name="owner_name" value="{{ old('owner_name', $business->owner_name) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input class="form-control" name="email" type="email" value="{{ old('email', $business->email) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input class="form-control" name="phone" value="{{ old('phone', $business->phone) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">WhatsApp Number</label>
                    <input class="form-control" name="whatsapp_number" value="{{ old('whatsapp_number', $business->whatsapp_number) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">City</label>
                    <input class="form-control" name="city" value="{{ old('city', $business->city) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Currency</label>
                    <input class="form-control" name="currency" value="{{ old('currency', $business->currency) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Timezone</label>
                    <input class="form-control" name="timezone" value="{{ old('timezone', $business->timezone) }}" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label">Address</label>
                    <textarea class="form-control" name="address" rows="3">{{ old('address', $business->address) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Logo</label>
                    <input class="form-control" name="logo" type="file">
                    @if($business->logo)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($business->logo) }}" alt="Logo" class="img-thumbnail mt-2" width="120">
                    @endif
                </div>
                <div class="col-12">
                    <button class="btn text-white" style="background: #008283;" type="submit">Save Business Profile</button>
                </div>
            </form>
        </div>
    </div>
@endsection
