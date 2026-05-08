@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-title">Customers</div>
            <div class="text-muted">Keep customer details, lifetime value, and order history in one place.</div>
        </div>
        <a class="btn text-white" href="{{ route('customers.create') }}" style="background: #008283;">Add Customer</a>
    </div>

    <div class="card card-soft">
        <div class="card-body">
            <form class="row g-3 mb-4">
                <div class="col-md-6">
                    <input class="form-control" name="search" placeholder="Search name, phone, WhatsApp, city" value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100" type="submit">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>City</th>
                            <th>Lifetime Value</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $customer->customer_name }}</div>
                                    <div class="text-muted small">{{ $customer->whatsapp_number }}</div>
                                </td>
                                <td>{{ $customer->phone ?: 'N/A' }}</td>
                                <td>{{ $customer->city ?: 'N/A' }}</td>
                                <td>Rs. {{ number_format($customer->lifetime_value, 2) }}</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('customers.show', $customer) }}">View</a>
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('customers.edit', $customer) }}">Edit</a>
                                    <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this customer?')" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state">No customers found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $customers->links() }}
        </div>
    </div>
@endsection
