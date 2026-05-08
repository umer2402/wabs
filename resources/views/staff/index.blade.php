@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="page-title mb-2">{{ $staff->exists ? 'Edit Staff Member' : 'Add Staff Member' }}</div>
                    <div class="text-muted small mb-3">
                        User slots remaining:
                        <strong>{{ $remainingUserLimit === null ? 'Unlimited' : $remainingUserLimit }}</strong>
                    </div>
                    <form action="{{ $staff->exists ? route('staff.update', $staff) : route('staff.store') }}" method="POST" class="row g-3">
                        @csrf
                        @if($staff->exists) @method('PUT') @endif
                        <div class="col-12">
                            <label class="form-label">Name</label>
                            <input class="form-control" name="name" value="{{ old('name', $staff->name) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Email</label>
                            <input class="form-control" name="email" type="email" value="{{ old('email', $staff->email) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Phone</label>
                            <input class="form-control" name="phone" value="{{ old('phone', $staff->phone) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Role</label>
                            <select class="form-select" name="role">
                                @foreach($appConfig['roles'] as $key => $label)
                                    @continue($key === 'super_admin')
                                    <option value="{{ $key }}" @selected(old('role', $staff->role ?: 'sales_staff') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status">
                                @foreach($appConfig['business_statuses'] as $key => $label)
                                    <option value="{{ $key }}" @selected(old('status', $staff->status ?: 'active') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Password {{ $staff->exists ? '(leave blank to keep current)' : '' }}</label>
                            <input class="form-control" name="password" type="password" {{ $staff->exists ? '' : 'required' }}>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Confirm Password</label>
                            <input class="form-control" name="password_confirmation" type="password" {{ $staff->exists ? '' : 'required' }}>
                        </div>
                        <div class="col-12">
                            <button class="btn text-white" style="background: #008283;" type="submit">Save Staff Member</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Staff List</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($staffMembers as $member)
                                    <tr>
                                        <td>{{ $member->name }}</td>
                                        <td>{{ $member->email }}</td>
                                        <td>{{ $member->display_role }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ ucfirst($member->status) }}</span></td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('staff.edit', $member) }}">Edit</a>
                                            <form action="{{ route('staff.destroy', $member) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this staff account?')" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="empty-state">No staff accounts added yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $staffMembers->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
