@extends('layouts.app')

@section('content')
    <div class="page-title mb-4">Settings</div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">Business Settings</div>
                <div class="card-body p-4">
                    <form action="{{ route('settings.update') }}" method="POST" class="row g-3">
                        @csrf
                        @method('PUT')
                        <div class="col-md-6">
                            <label class="form-label">Default Currency</label>
                            <input class="form-control" name="default_currency" value="{{ old('default_currency', $settings->default_currency) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Default Order Status</label>
                            <select class="form-select" name="default_order_status" required>
                                @foreach($appConfig['order_statuses'] as $status)
                                    <option value="{{ $status }}" @selected(old('default_order_status', $settings->default_order_status) === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Default WhatsApp Template</label>
                            <select class="form-select" name="default_whatsapp_template_id">
                                <option value="">Select template</option>
                                @foreach($templates as $template)
                                    <option value="{{ $template->id }}" @selected(old('default_whatsapp_template_id', $settings->default_whatsapp_template_id) == $template->id)>{{ $template->template_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Invoice Footer Text</label>
                            <textarea class="form-control" name="invoice_footer_text" rows="4">{{ old('invoice_footer_text', $settings->invoice_footer_text) }}</textarea>
                        </div>
                        <div class="col-12">
                            <button class="btn text-white" style="background: #008283;" type="submit">Save Business Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card card-soft">
                <div class="card-header bg-white border-0 pt-4 px-4 fw-semibold">WhatsApp Cloud API Settings</div>
                <div class="card-body p-4">
                    <form action="{{ route('settings.api.update') }}" method="POST" class="row g-3">
                        @csrf
                        @method('PUT')
                        <div class="col-md-6">
                            <label class="form-label">Phone Number ID</label>
                            <input class="form-control" name="phone_number_id" value="{{ old('phone_number_id', $apiSetting->phone_number_id) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Business Account ID</label>
                            <input class="form-control" name="business_account_id" value="{{ old('business_account_id', $apiSetting->business_account_id) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Access Token</label>
                            <textarea class="form-control" name="access_token" rows="3">{{ old('access_token', $apiSetting->access_token) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Webhook Verify Token</label>
                            <input class="form-control" name="webhook_verify_token" value="{{ old('webhook_verify_token', $apiSetting->webhook_verify_token) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">App Secret</label>
                            <input class="form-control" name="app_secret" value="{{ old('app_secret', $apiSetting->app_secret) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">API Status</label>
                            <select class="form-select" name="api_status">
                                <option value="inactive" @selected(old('api_status', $apiSetting->api_status) === 'inactive')>Inactive</option>
                                <option value="active" @selected(old('api_status', $apiSetting->api_status) === 'active')>Active</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <button class="btn btn-outline-secondary" type="submit">Save API Settings</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
