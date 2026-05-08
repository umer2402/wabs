<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\WhatsAppApiSetting;
use App\Models\WhatsAppIncomingMessage;
use App\Models\WhatsAppMessage;
use App\Models\WhatsAppMessageStatus;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class WhatsAppCloudApiService
{
    public function __construct(
        private readonly PhoneNumberService $phoneNumberService,
    ) {
    }

    public function sendTextMessage(WhatsAppApiSetting $setting, string $to, string $message): array
    {
        $this->assertConfigured($setting);

        return Http::withToken($setting->access_token)
            ->acceptJson()
            ->post($this->messagesUrl($setting), [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'text',
                'text' => [
                    'body' => $message,
                ],
            ])
            ->throw()
            ->json();
    }

    public function sendTemplateMessage(WhatsAppApiSetting $setting, string $to, string $templateName, string $language = 'en', array $components = []): array
    {
        $this->assertConfigured($setting);

        return Http::withToken($setting->access_token)
            ->acceptJson()
            ->post($this->messagesUrl($setting), [
                'messaging_product' => 'whatsapp',
                'to' => $to,
                'type' => 'template',
                'template' => [
                    'name' => $templateName,
                    'language' => ['code' => $language],
                    'components' => $components,
                ],
            ])
            ->throw()
            ->json();
    }

    public function verifyWebhook(?string $mode, ?string $token, ?string $challenge, WhatsAppApiSetting $setting): ?string
    {
        if ($mode === 'subscribe' && $token && hash_equals((string) $setting->webhook_verify_token, $token)) {
            return $challenge;
        }

        return null;
    }

    public function handleIncomingMessage(array $payload): void
    {
        foreach ($payload['entry'] ?? [] as $entry) {
            foreach ($entry['changes'] ?? [] as $change) {
                $value = $change['value'] ?? [];
                $metadata = $value['metadata'] ?? [];
                $phoneNumberId = $metadata['phone_number_id'] ?? null;
                $setting = WhatsAppApiSetting::where('phone_number_id', $phoneNumberId)->first();

                foreach ($value['messages'] ?? [] as $message) {
                    $from = $message['from'] ?? null;
                    $normalized = $this->phoneNumberService->normalize($from);
                    $customer = $setting?->business?->customers()
                        ->where('whatsapp_normalized', $normalized)
                        ->first();

                    WhatsAppIncomingMessage::updateOrCreate(
                        ['message_id' => $message['id'] ?? Str::uuid()->toString()],
                        [
                            'business_id' => $setting?->business_id,
                            'customer_id' => $customer?->id,
                            'from_number' => $from,
                            'message_type' => $message['type'] ?? 'text',
                            'message_body' => data_get($message, 'text.body'),
                            'status_payload' => $message,
                            'received_at' => now(),
                        ]
                    );
                }
            }
        }
    }

    public function handleStatusUpdate(array $payload): void
    {
        foreach ($payload['entry'] ?? [] as $entry) {
            foreach ($entry['changes'] ?? [] as $change) {
                $value = $change['value'] ?? [];

                foreach ($value['statuses'] ?? [] as $statusPayload) {
                    $messageId = $statusPayload['id'] ?? null;
                    $message = WhatsAppMessage::where('provider_message_id', $messageId)->first();

                    if (! $message) {
                        continue;
                    }

                    $message->update([
                        'status' => $statusPayload['status'] ?? $message->status,
                        'api_response' => json_encode($statusPayload),
                    ]);

                    WhatsAppMessageStatus::create([
                        'whatsapp_message_id' => $message->id,
                        'meta_message_id' => $messageId,
                        'status' => $statusPayload['status'] ?? 'sent',
                        'payload' => $statusPayload,
                        'status_at' => now(),
                    ]);
                }
            }
        }
    }

    private function assertConfigured(WhatsAppApiSetting $setting): void
    {
        abort_unless($setting->phone_number_id && $setting->access_token, 422, 'WhatsApp Cloud API credentials are incomplete.');
    }

    private function messagesUrl(WhatsAppApiSetting $setting): string
    {
        $base = rtrim((string) env('WHATSAPP_CLOUD_API_BASE_URL', 'https://graph.facebook.com'), '/');
        $version = env('WHATSAPP_CLOUD_API_VERSION', 'v20.0');

        return "{$base}/{$version}/{$setting->phone_number_id}/messages";
    }
}
