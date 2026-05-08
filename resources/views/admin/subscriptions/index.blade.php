@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="page-title mb-3">{{ $subscription->exists ? 'Edit Subscription' : 'Create Subscription' }}</div>
                    <form action="{{ $subscription->exists ? route('admin.subscriptions.update', $subscription) : route('admin.subscriptions.store') }}" method="POST" class="row g-3">
                        @csrf
                        @if($subscription->exists) @method('PUT') @endif
                        <div class="col-12">
                            <select class="form-select" name="business_id" required>
                                <option value="">Select business</option>
                                @foreach($businesses as $business)
                                    <option value="{{ $business->id }}" @selected(old('business_id', $subscription->business_id) == $business->id)>{{ $business->business_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <select class="form-select" name="plan_id" required>
                                <option value="">Select plan</option>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}" @selected(old('plan_id', $subscription->plan_id) == $plan->id)>{{ $plan->plan_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><input class="form-control" name="start_date" type="date" value="{{ old('start_date', optional($subscription->start_date)->format('Y-m-d')) }}" required></div>
                        <div class="col-md-6"><input class="form-control" name="end_date" type="date" value="{{ old('end_date', optional($subscription->end_date)->format('Y-m-d')) }}" required></div>
                        <div class="col-md-6">
                            <select class="form-select" name="billing_cycle">
                                <option value="monthly" @selected(old('billing_cycle', $subscription->billing_cycle ?: 'monthly') === 'monthly')>Monthly</option>
                                <option value="yearly" @selected(old('billing_cycle', $subscription->billing_cycle) === 'yearly')>Yearly</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <select class="form-select" name="status">
                                @foreach($appConfig['subscription_statuses'] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('status', $subscription->status ?: 'active') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><input class="form-control" name="order_limit_override" placeholder="Order override" type="number" value="{{ old('order_limit_override', $subscription->order_limit_override) }}"></div>
                        <div class="col-md-6"><input class="form-control" name="product_limit_override" placeholder="Product override" type="number" value="{{ old('product_limit_override', $subscription->product_limit_override) }}"></div>
                        <div class="col-md-6"><input class="form-control" name="user_limit_override" placeholder="User override" type="number" value="{{ old('user_limit_override', $subscription->user_limit_override) }}"></div>
                        <div class="col-md-6"><input class="form-control" name="whatsapp_message_limit_override" placeholder="Message override" type="number" value="{{ old('whatsapp_message_limit_override', $subscription->whatsapp_message_limit_override) }}"></div>
                        <div class="col-12"><textarea class="form-control" name="notes" rows="3" placeholder="Notes">{{ old('notes', $subscription->notes) }}</textarea></div>
                        <div class="col-12"><button class="btn text-white" style="background: #008283;" type="submit">Save Subscription</button></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Subscriptions</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Business</th><th>Plan</th><th>Period</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                            <tbody>
                                @forelse($subscriptions as $item)
                                    <tr>
                                        <td>{{ $item->business?->business_name }}</td>
                                        <td>{{ $item->plan?->plan_name }}</td>
                                        <td>{{ optional($item->start_date)->format('d M Y') }} - {{ optional($item->end_date)->format('d M Y') }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ ucfirst($item->status) }}</span></td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.subscriptions.edit', $item) }}">Edit</a>
                                            <form action="{{ route('admin.subscriptions.destroy', $item) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this subscription?')" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="empty-state">No subscriptions found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $subscriptions->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
