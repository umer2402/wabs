@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="page-title">WhatsApp Templates</div>
            <div class="text-muted">Create click-to-send templates for confirmations, shipping, delivery, and reminders.</div>
        </div>
        <a class="btn text-white" href="{{ route('whatsapp-templates.create') }}" style="background: #008283;">Add Template</a>
    </div>

    <div class="card card-soft">
        <div class="card-body">
            <form class="row g-3 mb-4">
                <div class="col-md-4">
                    <select class="form-select" name="template_type">
                        <option value="">All template types</option>
                        @foreach($appConfig['template_types'] as $type)
                            <option value="{{ $type }}" @selected(($filters['template_type'] ?? '') === $type)>{{ $type }}</option>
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
                            <th>Name</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Preview</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($templates as $template)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $template->template_name }}</div>
                                    <div class="text-muted small">{{ $template->approval_status }}</div>
                                </td>
                                <td>{{ $template->template_type }}</td>
                                <td><span class="badge bg-light text-dark border">{{ ucfirst($template->status) }}</span></td>
                                <td class="small text-muted">{{ \Illuminate\Support\Str::limit($template->message_body, 70) }}</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('whatsapp-templates.edit', $template) }}">Edit</a>
                                    <form action="{{ route('whatsapp-templates.destroy', $template) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this template?')" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state">No templates created yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $templates->links() }}
        </div>
    </div>
@endsection
