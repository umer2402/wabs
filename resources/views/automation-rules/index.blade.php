@extends('layouts.app')

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <div class="page-title mb-3">{{ $rule->exists ? 'Edit Automation Rule' : 'Add Automation Rule' }}</div>
                    <form action="{{ $rule->exists ? route('automation-rules.update', $rule) : route('automation-rules.store') }}" method="POST" class="row g-3">
                        @csrf
                        @if($rule->exists) @method('PUT') @endif
                        <div class="col-12">
                            <label class="form-label">Trigger Event</label>
                            <select class="form-select" name="trigger_event" required>
                                @foreach($appConfig['automation_triggers'] as $trigger)
                                    <option value="{{ $trigger }}" @selected(old('trigger_event', $rule->trigger_event) === $trigger)>{{ ucwords(str_replace('_', ' ', $trigger)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Template</label>
                            <select class="form-select" name="template_id">
                                <option value="">Select template</option>
                                @foreach($templates as $template)
                                    <option value="{{ $template->id }}" @selected(old('template_id', $rule->template_id) == $template->id)>{{ $template->template_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Send Via</label>
                            <select class="form-select" name="send_via">
                                @foreach($appConfig['whatsapp_send_types'] as $type)
                                    <option value="{{ $type }}" @selected(old('send_via', $rule->send_via ?: 'click_to_send') === $type)>{{ ucfirst(str_replace('_', ' ', $type)) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Delay Minutes</label>
                            <input class="form-control" name="delay_minutes" type="number" min="0" value="{{ old('delay_minutes', $rule->delay_minutes ?? 0) }}">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" id="is_enabled" name="is_enabled" type="checkbox" value="1" @checked(old('is_enabled', $rule->is_enabled ?? true))>
                                <label class="form-check-label" for="is_enabled">Enabled</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <button class="btn text-white" style="background: #008283;" type="submit">Save Rule</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Automation Rules</div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>Trigger</th><th>Template</th><th>Send Via</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                            <tbody>
                                @forelse($rules as $item)
                                    <tr>
                                        <td>{{ ucwords(str_replace('_', ' ', $item->trigger_event)) }}</td>
                                        <td>{{ $item->template?->template_name ?: 'N/A' }}</td>
                                        <td>{{ ucfirst(str_replace('_', ' ', $item->send_via)) }}</td>
                                        <td><span class="badge bg-light text-dark border">{{ $item->is_enabled ? 'Enabled' : 'Disabled' }}</span></td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('automation-rules.edit', $item) }}">Edit</a>
                                            <form action="{{ route('automation-rules.destroy', $item) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this rule?')" type="submit">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="empty-state">No automation rules found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    {{ $rules->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
