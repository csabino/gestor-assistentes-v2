<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Consulta o script remoto que o usuário mantém dentro do ambiente do Omni/OsTicket (fora deste
 * servidor) - esse script é só leitura, devolve o estado atual dos tickets abertos (quem falou por
 * último, quando). Toda a regra de negócio (tentativas, intervalo, mensagens, janela de 24h da
 * Meta) fica em AssistantController::processOmniResumptions() - esta classe só busca o dado cru.
 */
class OmniResumptionService
{
    public function fetchTicketStatuses(string $statusUrl): array
    {
        try {
            $response = Http::timeout(15)->get($statusUrl);

            if (!$response->successful()) {
                Log::warning('Omni Resumption: endpoint de status remoto retornou erro HTTP', [
                    'status' => $response->status(),
                    'url' => $statusUrl,
                ]);
                return [];
            }

            $tickets = $response->json('tickets') ?? [];
            return is_array($tickets) ? $tickets : [];
        } catch (\Throwable $e) {
            Log::error('Omni Resumption: erro ao consultar status remoto: ' . $e->getMessage());
            return [];
        }
    }
}
