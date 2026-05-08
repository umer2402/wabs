@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="page-title mb-3">{{ $plan->exists ? 'Edit Plan' : 'Create Plan' }}</div>
                    <form action="{{ $plan->exists ? route('admin.plans.update', $plan) : route('admin.plans.store') }}" method="POST" class="row g-3">
                        @csrf
                        @if($plan->exists) @method('PUT') @endif
                        <div class="col-12"><input class="form-control" name="plan_name" placeholder="Plan name" value="{{ old('plan_name', $plan->plan_name) }}" required></div>
                        <div class="col-12"><input class="form-control" name="slug" placeholder="Slug" value="{{ old('slug', $plan->slug) }}" required></div>
                        <div class="col-md-6"><input class="form-control" name="monthly_price" placeholder="Monthly price" step="0.01" type="number" value="{{ old('monthly_price', $plan->monthly_price) }}" required></div>
                        <div class="col-md-6"><input class="form-control" name="yearly_price" placeholder="Yearly price" step="0.01" type="number" value="{{ old('yearly_price', $plan->yearly_price) }}" required></div>
                        <div class="col-md-6"><input class="form-control" name="order_limit" placeholder="Order limit" type="number" value="{{ old('order_limit', $plan->order_limit) }}"></div>
                        <div class="col-md-6"><input class="form-control" name="product_limit" placeholder="Product limit" type="number" value="{{ old('product_limit', $plan->product_limit) }}"></div>
                        <div class="col-md-6"><input class="form-control" name="user_limit" placeholder="User limit" type="number" value="{{ old('user_limit', $plan->user_limit) }}"></div>
                        <div class="col-md-6"><input class="form-control" name="whatsapp_message_limit" placeholder="Message limit" type="number" value="{{ old('whatsapp_message_limit', $plan->whatsapp_message_limit) }}"></div>
                        <div class="col-12">
                            <select class="form-select" name="status">
                                <option value="active" @selected(old('status', $plan->status ?: 'active') === 'active')>Active</option>
                                <option value="inactive" @selected(old('status', $plan->status) === 'inactive')>Inactive</option>
                            </select>
                        </div>
                        <div class="col-12"><button class="btn text-white" style="background: #008283;" type="submit">Save Plan</button></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Plans</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Plan</th><th>Monthly</th><th>Orders</th><th>Users</th><th class="text-end">Actions</th></tr></thead>
                            <tbody>
                                @forelse($plans as $item)
                                    <tr>
                                        <td>{{ $item->plan_name }}</td>
                                        <td>Rs. {{ number_format($item->monthly_price, 2) }}</td>
                                        <td>{{ $item->order_limit ?? 'Unlimited' }}</td>
                                        <td>{{ $item->user_limit ?? 'Unlimited' }}</td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.plans.edit', $item) }}">Edit</a>
                                            <form action="{{ route('admin.plans.destroy', $item) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this plan?')" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="empty-state">No plans found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $plans->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
