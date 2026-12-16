<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Chama a API de Conectores da LiveKit Cloud (Twirp sobre HTTP, POST
 * /twirp/livekit.Connector/<Metodo>, confirmado contra o proto oficial
 * livekit_connector.proto / livekit_connector_whatsapp.proto) pra aceitar/encerrar
 * ligações da Calling API da Meta e delegar pra uma sala com agente de voz. A LiveKit
 * faz sozinha as chamadas pre_accept/accept na Graph API da Meta - aqui só repassamos o
 * token de acesso da Meta e a SDP offer recebida no webhook.
 *
 * ATENÇÃO: a casing exata dos campos JSON (camelCase vs snake_case) e a grant de vídeo
 * exigida no JWT não estão documentadas publicamente pra este serviço especificamente -
 * usamos aqui o padrão protojson (camelCase) e uma grant ampla (roomCreate+roomAdmin),
 * e ajustamos conforme a resposta real da LiveKit no primeiro teste ao vivo (não há
 * ambiente de dev local pra validar isso offline).
 */
class LiveKitConnectorService
{
    private function signJwt(array $extraClaims = []): string
    {
        $apiKey = env('LIVEKIT_API_KEY');
        $apiSecret = env('LIVEKIT_API_SECRET');
        $now = time();

        $header = ['alg' => 'HS256', 'typ' => 'JWT'];
        $payload = array_merge([
            'iss' => $apiKey,
            'nbf' => $now,
            'exp' => $now + 600,
            'video' => ['roomCreate' => true, 'roomAdmin' => true, 'roomList' => true],
        ], $extraClaims);

        $b64 = fn (array $data) => rtrim(strtr(base64_encode(json_encode($data)), '+/', '-_'), '=');
        $signingInput = $b64($header) . '.' . $b64($payload);
        $signature = rtrim(strtr(base64_encode(hash_hmac('sha256', $signingInput, $apiSecret, true)), '+/', '-_'), '=');

        return $signingInput . '.' . $signature;
    }

    private function call(string $method, array $body): ?array
    {
        $baseUrl = rtrim(str_replace(['wss://', 'ws://'], ['https://', 'http://'], env('LIVEKIT_URL', '')), '/');
        if (empty($baseUrl) || empty(env('LIVEKIT_API_KEY')) || empty(env('LIVEKIT_API_SECRET'))) {
            Log::error("LiveKit Connector: credenciais LIVEKIT_URL/API_KEY/API_SECRET não configuradas.");
            return null;
        }

        try {
            $response = Http::withToken($this->signJwt())
                ->timeout(20)
                ->post("{$baseUrl}/twirp/livekit.Connector/{$method}", $body);

            if ($response->failed()) {
                Log::error("LiveKit Connector: falha em {$method}", [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
                return null;
            }

            return $response->json() ?? [];
        } catch (\Throwable $e) {
            Log::error("LiveKit Connector: exceção em {$method}: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Aceita a ligação (evento "connect" da Meta) e despacha o agente de voz pra sala
     * criada. Retorna o room_name criado pela LiveKit, ou null em falha.
     */
    public function acceptWhatsAppCall(
        string $callId,
        array $sdpOffer,
        string $phoneNumberId,
        string $metaAccessToken,
        string $agentName,
        array $participantMetadata = [],
        string $cloudApiVersion = '21.0'
    ): ?string {
        $result = $this->call('AcceptWhatsAppCall', [
            'whatsappPhoneNumberId' => $phoneNumberId,
            'whatsappApiKey' => $metaAccessToken,
            'whatsappCallId' => $callId,
            'whatsappCloudApiVersion' => $cloudApiVersion,
            'sdp' => [
                'type' => $sdpOffer['type'] ?? 'offer',
                'sdp' => $sdpOffer['sdp'] ?? '',
            ],
            'agents' => [['agentName' => $agentName]],
            'participantMetadata' => json_encode($participantMetadata),
        ]);

        return $result['roomName'] ?? $result['room_name'] ?? null;
    }

    public function disconnectWhatsAppCall(string $callId, ?string $metaAccessToken = null, string $reason = 'USER_INITIATED'): void
    {
        $this->call('DisconnectWhatsAppCall', array_filter([
            'whatsappCallId' => $callId,
            'whatsappApiKey' => $metaAccessToken,
            'disconnectReason' => $reason,
        ]));
    }
}
