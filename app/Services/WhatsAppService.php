<?php

namespace App\Services;

use App\Jobs\SendWhatsAppCloudMessageJob;
use App\Models\Business;
use App\Models\Order;
use App\Models\User;
use App\Models\WhatsAppMessage;
use App\Models\WhatsAppTemplate;

class WhatsAppService
{
    public function __construct(
        private readonly PhoneNumberService $phoneNumberService,
        private readonly ActivityLogService $activityLogService,
    ) {
    }

    public function renderTemplate(string $messageBody, array $variables): string
    {
        $search = [];
        $replace = [];

        foreach ($variables as $key => $value) {
            $search[] = '{'.$key.'}';
            $replace[] = (string) $value;
        }

        return str_replace($search, $replace, $messageBody);
    }

    public function buildOrderVariables(Order $order): array
    {
        $business = $order->business;
        $customer = $order->customer;

        return [
            'customer_name' => $customer?->customer_name ?? 'Customer',
            'order_number' => $order->order_number,
            'total_amount' => number_format((float) $order->total_amount, 2),
            'paid_amount' => number_format((float) $order->paid_amount, 2),
            'remaining_amount' => number_format((float) $order->remaining_amount, 2),
            'order_status' => $order->order_status,
            'tracking_number' => $order->tracking_number ?: 'N/A',
            'business_name' => $business?->business_name ?? config('app.name'),
            'business_phone' => $business?->phone ?? '',
        ];
    }

    public function prepareOrderMessage(Order $order, ?WhatsAppTemplate $template = null, ?string $customMessage = null): array
    {
        $order->loadMissing('customer', 'business');

        $message = $customMessage;

        if (! $message && $template) {
            $message = $this->renderTemplate($template->message_body, $this->buildOrderVariables($order));
        }

        $message ??= $this->renderTemplate(
            'Dear {customer_name}, your order #{order_number} is now {order_status}. Total Amount: Rs. {total_amount}. Thank you for shopping with {business_name}.',
            $this->buildOrderVariables($order)
        );

        $link = $this->phoneNumberService->toWaMeLink($order->customer->whatsapp_number, $message);

        return [
            'phone_number' => $this->phoneNumberService->normalize($order->customer->whatsapp_number),
            'message_body' => $message,
            'link' => $link,
        ];
    }

    public function logClickToSend(Order $order, ?WhatsAppTemplate $template, string $message, User $user): WhatsAppMessage
    {
        $payload = $this->prepareOrderMessage($order, $template, $message);

        $record = WhatsAppMessage::create([
            'business_id' => $order->business_id,
            'customer_id' => $order->customer_id,
            'order_id' => $order->id,
            'template_id' => $template?->id,
            'phone_number' => $payload['phone_number'],
            'message_body' => $payload['message_body'],
            'send_type' => 'click_to_send',
            'status' => 'opened',
            'sent_by' => $user->id,
            'sent_at' => now(),
        ]);

        $this->activityLogService->log(
            'whatsapp.click_to_send_opened',
            "WhatsApp click-to-send opened for order {$order->order_number}.",
            $order->business,
            $user,
            ['order_id' => $order->id, 'message_id' => $record->id]
        );

        return $record;
    }

    public function queueCloudMessage(Order $order, ?WhatsAppTemplate $template, string $message, User $user): WhatsAppMessage
    {
        $payload = $this->prepareOrderMessage($order, $template, $message);

        $record = WhatsAppMessage::create([
            'business_id' => $order->business_id,
            'customer_id' => $order->customer_id,
            'order_id' => $order->id,
            'template_id' => $template?->id,
            'phone_number' => $payload['phone_number'],
            'message_body' => $payload['message_body'],
            'send_type' => 'cloud_api',
            'status' => 'queued',
            'sent_by' => $user->id,
        ]);

        SendWhatsAppCloudMessageJob::dispatch($record->id);

        return $record;
    }

    public function defaultTemplateForBusiness(Business $business, string $type): ?WhatsAppTemplate
    {
        return $business->whatsappTemplates()
            ->where('status', 'active')
            ->where('template_type', $type)
            ->orderByDesc('is_default')
            ->first();
    }
}
