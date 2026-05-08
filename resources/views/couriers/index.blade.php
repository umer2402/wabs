@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="page-title mb-3">{{ $courier->exists ? 'Edit Courier' : 'Add Courier' }}</div>
                    <form action="{{ $courier->exists ? route('couriers.update', $courier) : route('couriers.store') }}" method="POST" class="row g-3">
                        @csrf
                        @if($courier->exists) @method('PUT') @endif
                        <div class="col-12">
                            <label class="form-label">Courier Name</label>
                            <input class="form-control" name="courier_name" value="{{ old('courier_name', $courier->courier_name) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Contact Number</label>
                            <input class="form-control" name="contact_number" value="{{ old('contact_number', $courier->contact_number) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Tracking URL</label>
                            <input class="form-control" name="tracking_url" placeholder="https://tracking.example.com/{tracking_number}" value="{{ old('tracking_url', $courier->tracking_url) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                @foreach($appConfig['business_statuses'] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('status', $courier->status ?: 'active') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <button class="btn text-white" style="background: #008283;" type="submit">Save Courier</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Courier List</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Courier</th>
                                    <th>Contact</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($couriers as $item)
                                    <tr>
                                        <td>{{ $item->courier_name }}</td>
                                        <td>{{ $item->contact_number ?: 'N/A' }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ ucfirst($item->status) }}</span></td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('couriers.edit', $item) }}">Edit</a>
                                            <form action="{{ route('couriers.destroy', $item) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this courier?')" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="empty-state">No couriers found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $couriers->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
