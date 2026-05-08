@extends('layouts.app')

@section('content')
    <div class="page-title mb-3">{{ $template->exists ? 'Edit Template' : 'Add Template' }}</div>
    <div class="card card-soft">
        <div class="card-body p-4">
            <form action="{{ $template->exists ? route('whatsapp-templates.update', $template) : route('whatsapp-templates.store') }}" method="POST" class="row g-3">
                @csrf
                @if($template->exists) @method('PUT') @endif
                <div class="col-md-6">
                    <label class="form-label">Template Name</label>
                    <input class="form-control" name="template_name" value="{{ old('template_name', $template->template_name) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Template Type</label>
                    <select class="form-select" name="template_type" required>
                        @foreach($appConfig['template_types'] as $type)
                            <option value="{{ $type }}" @selected(old('template_type', $template->template_type) === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status" required>
                        @foreach($appConfig['business_statuses'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $template->status ?: 'active') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <select class="form-select" name="category">
                        <option value="">Select category</option>
                        @foreach($appConfig['template_categories'] as $category)
                            <option value="{{ $category }}" @selected(old('category', $template->category) === $category)>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Language</label>
                    <input class="form-control" name="language" value="{{ old('language', $template->language ?: 'en') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Approval Status</label>
                    <select class="form-select" name="approval_status">
                        @foreach($appConfig['template_approval_statuses'] as $status)
                            <option value="{{ $status }}" @selected(old('approval_status', $template->approval_status ?: 'Draft') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Message Body</label>
                    <textarea class="form-control" name="message_body" rows="8" required>{{ old('message_body', $template->message_body) }}</textarea>
                    <div class="text-muted small mt-2">
                        Variables: {customer_name}, {order_number}, {total_amount}, {paid_amount}, {remaining_amount}, {order_status}, {tracking_number}, {business_name}, {business_phone}
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Meta Template ID</label>
                    <input class="form-control" name="meta_template_id" value="{{ old('meta_template_id', $template->meta_template_id) }}">
                </div>
                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check mt-4">
                        <input class="form-check-input" id="is_default" name="is_default" type="checkbox" value="1" @checked(old('is_default', $template->is_default))>
                        <label class="form-check-label" for="is_default">Set as default for this template type</label>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn text-white" style="background: #008283;" type="submit">Save Template</button>
                    <a class="btn btn-light" href="{{ route('whatsapp-templates.index') }}">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
