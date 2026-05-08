<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\WhatsAppApiSetting;
use App\Services\WhatsAppCloudApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class WhatsAppWebhookController extends Controller
{
    public function __construct(
        private readonly WhatsAppCloudApiService $cloudApiService,
    ) {
    }

    public function verify(Request $request): Response
    {
        $setting = WhatsAppApiSetting::where('webhook_verify_token', $request->query('hub_verify_token'))->first();

        abort_unless($setting, 403);

        $challenge = $this->cloudApiService->verifyWebhook(
            $request->query('hub_mode'),
            $request->query('hub_verify_token'),
            $request->query('hub_challenge'),
            $setting
        );

        abort_unless($challenge !== null, 403);

        return response($challenge, 200);
    }

    public function receive(Request $request): JsonResponse
    {
        $payload = $request->all();
        $this->cloudApiService->handleIncomingMessage($payload);
        $this->cloudApiService->handleStatusUpdate($payload);

        return response()->json(['status' => 'ok']);
    }
}
