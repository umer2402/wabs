@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-title">Categories</div>
            <div class="text-muted">Organize products for faster order entry and filtering.</div>
        </div>
        <a class="btn text-white" href="{{ route('categories.create') }}" style="background: #008283;">Add Category</a>
    </div>

    <div class="card card-soft">
        <div class="card-body">
            <form class="row g-3 mb-4">
                <div class="col-md-5">
                    <input class="form-control" name="search" placeholder="Search category name" value="{{ $filters['search'] ?? '' }}">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="">All statuses</option>
                        @foreach($appConfig['business_statuses'] as $key => $label)
                            <option value="{{ $key }}" @selected(($filters['status'] ?? '') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-outline-secondary w-100" type="submit">Filter</button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Products</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if($category->category_image)
                                            <img src="{{ \Illuminate\Support\Facades\Storage::url($category->category_image) }}" class="rounded" width="48" height="48" alt="">
                                        @endif
                                        <div>
                                            <div class="fw-semibold">{{ $category->category_name }}</div>
                                            <div class="text-muted small">{{ $category->created_at->format('d M Y') }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $category->products_count }}</td>
                                <td><span class="badge bg-light text-dark border">{{ ucfirst($category->status) }}</span></td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('categories.edit', $category) }}">Edit</a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this category?')" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="empty-state">No categories found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $categories->links() }}
        </div>
    </div>
@endsection
