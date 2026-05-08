<?php

namespace App\Jobs;

use App\Models\WhatsAppMessage;
use App\Models\WhatsAppMessageStatus;
use App\Services\WhatsAppCloudApiService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class SendWhatsAppCloudMessageJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [60, 300, 900];

    public function __construct(
        public readonly int $messageId,
    ) {
    }

    /**
     * Create a new job instance.
     */
    public function handle(WhatsAppCloudApiService $service): void
    {
        $message = WhatsAppMessage::with('business.apiSetting')->find($this->messageId);

        if (! $message) {
            return;
        }

        $setting = $message->business?->apiSetting;

        if (! $setting) {
            $message->update([
                'status' => 'failed',
                'api_response' => json_encode(['error' => 'Missing WhatsApp API settings.']),
            ]);

            return;
        }

        $response = $service->sendTextMessage($setting, $message->phone_number, $message->message_body);
        $providerMessageId = data_get($response, 'messages.0.id');

        $message->update([
            'provider_message_id' => $providerMessageId,
            'status' => 'sent',
            'api_response' => json_encode($response),
            'sent_at' => now(),
        ]);

        WhatsAppMessageStatus::create([
            'whatsapp_message_id' => $message->id,
            'meta_message_id' => $providerMessageId,
            'status' => 'sent',
            'payload' => $response,
            'status_at' => now(),
        ]);
    }

    /**
     * Handle a job failure.
     */
    public function failed(Throwable $exception): void
    {
        $message = WhatsAppMessage::find($this->messageId);

        if (! $message) {
            return;
        }

        $message->update([
            'status' => 'failed',
            'api_response' => json_encode([
                'error' => $exception->getMessage(),
            ]),
        ]);
    }
}
