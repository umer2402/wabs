@extends('layouts.app')

@section('content')
    <div class="page-title mb-3">{{ $category->exists ? 'Edit Category' : 'Add Category' }}</div>
    <div class="card card-soft">
        <div class="card-body p-4">
            <form action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" method="POST" enctype="multipart/form-data" class="row g-3">
                @csrf
                @if($category->exists) @method('PUT') @endif
                <div class="col-md-6">
                    <label class="form-label">Category Name</label>
                    <input class="form-control" name="category_name" value="{{ old('category_name', $category->category_name) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status" required>
                        @foreach($appConfig['business_statuses'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $category->status ?: 'active') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Image</label>
                    <input class="form-control" name="category_image" type="file">
                </div>
                <div class="col-12">
                    <button class="btn text-white" style="background: #008283;" type="submit">Save Category</button>
                    <a class="btn btn-light" href="{{ route('categories.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
