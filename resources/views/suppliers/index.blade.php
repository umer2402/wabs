@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="page-title mb-3">{{ $supplier->exists ? 'Edit Supplier' : 'Add Supplier' }}</div>
                    <form action="{{ $supplier->exists ? route('suppliers.update', $supplier) : route('suppliers.store') }}" method="POST" class="row g-3">
                        @csrf
                        @if($supplier->exists) @method('PUT') @endif
                        <div class="col-12"><input class="form-control" name="supplier_name" placeholder="Supplier name" value="{{ old('supplier_name', $supplier->supplier_name) }}" required></div>
                        <div class="col-12"><input class="form-control" name="contact_person" placeholder="Contact person" value="{{ old('contact_person', $supplier->contact_person) }}"></div>
                        <div class="col-12"><input class="form-control" name="phone" placeholder="Phone" value="{{ old('phone', $supplier->phone) }}"></div>
                        <div class="col-12"><input class="form-control" name="email" placeholder="Email" type="email" value="{{ old('email', $supplier->email) }}"></div>
                        <div class="col-12"><input class="form-control" name="city" placeholder="City" value="{{ old('city', $supplier->city) }}"></div>
                        <div class="col-12"><textarea class="form-control" name="address" placeholder="Address" rows="2">{{ old('address', $supplier->address) }}</textarea></div>
                        <div class="col-12"><textarea class="form-control" name="notes" placeholder="Notes" rows="3">{{ old('notes', $supplier->notes) }}</textarea></div>
                        <div class="col-12">
                            <select class="form-select" name="status">
                                <option value="active" @selected(old('status', $supplier->status ?: 'active') === 'active')>Active</option>
                                <option value="inactive" @selected(old('status', $supplier->status) === 'inactive')>Inactive</option>
                            </select>
                        </div>
                        <div class="col-12"><button class="btn text-white" style="background: #008283;" type="submit">Save Supplier</button></div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Suppliers</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Supplier</th><th>Contact</th><th>City</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                            <tbody>
                                @forelse($suppliers as $item)
                                    <tr>
                                        <td>{{ $item->supplier_name }}</td>
                                        <td>{{ $item->phone ?: $item->email }}</td>
                                        <td>{{ $item->city ?: 'N/A' }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ ucfirst($item->status) }}</span></td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('suppliers.edit', $item) }}">Edit</a>
                                            <form action="{{ route('suppliers.destroy', $item) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this supplier?')" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="empty-state">No suppliers found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $suppliers->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
