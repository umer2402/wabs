@extends('layouts.app')

@section('content')
    <div class="page-title mb-3">{{ $customer->exists ? 'Edit Customer' : 'Add Customer' }}</div>
    <div class="card card-soft">
        <div class="card-body p-4">
            <form action="{{ $customer->exists ? route('customers.update', $customer) : route('customers.store') }}" method="POST" class="row g-3">
                @csrf
                @if($customer->exists) @method('PUT') @endif
                <div class="col-md-6">
                    <label class="form-label">Customer Name</label>
                    <input class="form-control" name="customer_name" value="{{ old('customer_name', $customer->customer_name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">WhatsApp Number</label>
                    <input class="form-control" name="whatsapp_number" value="{{ old('whatsapp_number', $customer->whatsapp_number) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Phone</label>
                    <input class="form-control" name="phone" value="{{ old('phone', $customer->phone) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email</label>
                    <input class="form-control" name="email" type="email" value="{{ old('email', $customer->email) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">City</label>
                    <input class="form-control" name="city" value="{{ old('city', $customer->city) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Follow-up Date</label>
                    <input class="form-control" name="follow_up_at" type="datetime-local" value="{{ old('follow_up_at', optional($customer->follow_up_at)->format('Y-m-d\TH:i')) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">VIP Customer</label>
                    <select class="form-select" name="is_vip">
                        <option value="0" @selected(!old('is_vip', $customer->is_vip))>No</option>
                        <option value="1" @selected(old('is_vip', $customer->is_vip))>Yes</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status">
                        @foreach($appConfig['customer_statuses'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $customer->status ?: 'active') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Address</label>
                    <textarea class="form-control" name="address" rows="3">{{ old('address', $customer->address) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Notes</label>
                    <textarea class="form-control" name="notes" rows="3">{{ old('notes', $customer->notes) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Follow-up Notes</label>
                    <textarea class="form-control" name="follow_up_notes" rows="3">{{ old('follow_up_notes', $customer->follow_up_notes) }}</textarea>
                </div>
                <div class="col-12">
                    <button class="btn text-white" style="background: #008283;" type="submit">Save Customer</button>
                    <a class="btn btn-light" href="{{ route('customers.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
