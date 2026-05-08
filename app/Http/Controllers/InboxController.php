<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\WhatsAppIncomingMessage;
use App\Models\WhatsAppMessage;
use App\Models\WhatsAppMessageStatus;
use App\Services\PhoneNumberService;
use App\Services\WhatsAppCloudApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InboxController extends Controller
{
    public function __construct(
        private readonly WhatsAppCloudApiService $cloudApiService,
        private readonly PhoneNumberService $phoneNumberService,
    ) {
    }

    public function index(Request $request): View
    {
        $messages = WhatsAppIncomingMessage::query()
            ->where('business_id', $this->business()->id)
            ->with(['customer', 'order'])
            ->latest('received_at')
            ->get();

        $conversations = $messages
            ->groupBy(fn ($message) => $message->from_number)
            ->map(function ($items, $phone) {
                $latest = $items->first();

                return [
                    'phone' => $phone,
                    'customer' => $latest->customer,
                    'latest_message' => $latest,
                    'unread_count' => $items->where('is_read', false)->count(),
                ];
            })
            ->values();

        $selectedPhone = $request->string('phone')->toString() ?: ($conversations->first()['phone'] ?? null);
        $thread = $messages->where('from_number', $selectedPhone)->values();
        $selectedCustomer = $thread->first()?->customer;

        return view('inbox.index', [
            'conversations' => $conversations,
            'thread' => $thread,
            'selectedPhone' => $selectedPhone,
            'selectedCustomer' => $selectedCustomer,
            'recentOrders' => $selectedCustomer
                ? Order::forBusiness($this->business()->id)->where('customer_id', $selectedCustomer->id)->latest('order_date')->take(5)->get()
                : collect(),
        ]);
    }

    public function reply(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone_number' => ['required', 'string'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'message' => ['required', 'string'],
        ]);

        $setting = $this->business()->apiSetting;
        abort_unless($setting, 422, 'WhatsApp API settings are not configured.');

        $normalized = $this->phoneNumberService->normalize($validated['phone_number']);
        abort_unless($normalized, 422, 'Invalid WhatsApp number.');

        $response = $this->cloudApiService->sendTextMessage($setting, $normalized, $validated['message']);

        $message = WhatsAppMessage::create([
            'business_id' => $this->business()->id,
            'customer_id' => $validated['customer_id'] ?? null,
            'phone_number' => $normalized,
            'message_body' => $validated['message'],
            'send_type' => 'cloud_api',
            'status' => 'sent',
            'provider_message_id' => data_get($response, 'messages.0.id'),
            'api_response' => json_encode($response),
            'sent_by' => $this->user()?->id,
            'sent_at' => now(),
        ]);

        WhatsAppMessageStatus::create([
            'whatsapp_message_id' => $message->id,
            'meta_message_id' => $message->provider_message_id,
            'status' => 'sent',
            'payload' => $response,
            'status_at' => now(),
        ]);

        return back()->with('success', 'Reply sent successfully.');
    }

    public function createCustomer(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'phone_number' => ['required', 'string'],
            'customer_name' => ['required', 'string', 'max:255'],
        ]);

        $customer = Customer::firstOrCreate(
            [
                'business_id' => $this->business()->id,
                'whatsapp_normalized' => $this->phoneNumberService->normalize($validated['phone_number']),
            ],
            [
                'customer_name' => $validated['customer_name'],
                'whatsapp_number' => $validated['phone_number'],
                'status' => 'active',
            ]
        );

        return redirect()
            ->route('inbox.index', ['phone' => $validated['phone_number']])
            ->with('success', "Customer {$customer->customer_name} created successfully.");
    }
}
