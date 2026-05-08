@extends('layouts.app')

@section('content')
    <div class="page-title mb-3">Update Order</div>

    <div class="card card-soft">
        <div class="card-body p-4">
            <form action="{{ route('orders.update', $order) }}" method="POST" class="row g-3">
                @csrf
                @method('PUT')
                <div class="col-md-4">
                    <label class="form-label">Order Status</label>
                    <select class="form-select" name="order_status" required>
                        @foreach($appConfig['order_statuses'] as $status)
                            <option value="{{ $status }}" @selected(old('order_status', $order->order_status) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Courier</label>
                    <select class="form-select" name="courier_id">
                        <option value="">Select courier</option>
                        @foreach($couriers as $courier)
                            <option value="{{ $courier->id }}" @selected(old('courier_id', $order->courier_id) == $courier->id)>{{ $courier->courier_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tracking Number</label>
                    <input class="form-control" name="tracking_number" value="{{ old('tracking_number', $order->tracking_number) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Admin Note</label>
                    <textarea class="form-control" name="admin_note" rows="4">{{ old('admin_note', $order->admin_note) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status Note</label>
                    <textarea class="form-control" name="note" rows="4">{{ old('note') }}</textarea>
                </div>
                <div class="col-12">
                    <button class="btn text-white" style="background: #008283;" type="submit">Save Changes</button>
                    <a class="btn btn-light" href="{{ route('orders.show', $order) }}">Back</a>
                </div>
            </form>
        </div>
    </div>
@endsection
