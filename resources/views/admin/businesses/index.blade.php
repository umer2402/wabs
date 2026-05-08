@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="page-title mb-3">{{ $business->exists ? 'Edit Business' : 'Create Business' }}</div>
                    <form action="{{ $business->exists ? route('admin.businesses.update', $business) : route('admin.businesses.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                        @csrf
                        @if($business->exists) @method('PUT') @endif
                        <div class="col-12"><input class="form-control" name="business_name" placeholder="Business name" value="{{ old('business_name', $business->business_name) }}" required></div>
                        <div class="col-12"><input class="form-control" name="owner_name" placeholder="Owner name" value="{{ old('owner_name', $business->owner_name) }}" required></div>
                        <div class="col-12"><input class="form-control" name="email" placeholder="Business admin email" type="email" value="{{ old('email', $business->email) }}"></div>
                        <div class="col-12"><input class="form-control" name="phone" placeholder="Phone" value="{{ old('phone', $business->phone) }}"></div>
                        <div class="col-12"><input class="form-control" name="whatsapp_number" placeholder="WhatsApp number" value="{{ old('whatsapp_number', $business->whatsapp_number) }}"></div>
                        <div class="col-12"><input class="form-control" name="city" placeholder="City" value="{{ old('city', $business->city) }}"></div>
                        <div class="col-12"><textarea class="form-control" name="address" placeholder="Address" rows="2">{{ old('address', $business->address) }}</textarea></div>
                        <div class="col-md-6"><input class="form-control" name="currency" placeholder="Currency" value="{{ old('currency', $business->currency ?: 'Rs.') }}" required></div>
                        <div class="col-md-6"><input class="form-control" name="timezone" placeholder="Timezone" value="{{ old('timezone', $business->timezone ?: 'Asia/Karachi') }}" required></div>
                        <div class="col-md-6">
                            <select class="form-select" name="status">
                                <option value="active" @selected(old('status', $business->status ?: 'active') === 'active')>Active</option>
                                <option value="inactive" @selected(old('status', $business->status) === 'inactive')>Inactive</option>
                            </select>
                        </div>
                        <div class="col-md-6"><input class="form-control" name="logo" type="file"></div>
                        <div class="col-12"><button class="btn text-white" style="background: #008283;" type="submit">Save Business</button></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Businesses</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Business</th><th>Owner</th><th>Plan</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                            <tbody>
                                @forelse($businesses as $item)
                                    <tr>
                                        <td>{{ $item->business_name }}</td>
                                        <td>{{ $item->owner_name }}</td>
                                        <td>{{ $item->currentSubscription?->plan?->plan_name ?: 'No plan' }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ ucfirst($item->status) }}</span></td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.businesses.edit', $item) }}">Edit</a>
                                            <form action="{{ route('admin.businesses.destroy', $item) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this business?')" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="empty-state">No businesses found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $businesses->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
