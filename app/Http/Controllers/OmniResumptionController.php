<?php

namespace App\Http\Controllers;

use App\Models\Assistant;
use App\Models\Setting;
use Illuminate\Http\Request;

/**
 * Módulo "Retomada de Atendimento via Omni" - primo próximo da Automação (mesma estrutura:
 * N tentativas, uma mensagem por tentativa, intervalo, template-ou-texto), mas acionado pelo
 * estado de tickets no Omni/OsTicket (via script remoto), não por silêncio no nosso webhook.
 */
class OmniResumptionController extends Controller
{
    public function handle(Request $request)
    {
        if ($request->isMethod('post')) {
            $action = $request->input('action');
            if ($action === 'update_omni_resumption') return $this->updateOmniResumption($request);
        }

        $assistantId = (int) $request->query('assistant_id');
        $assistant = Assistant::findOrFail($assistantId);

        $omniWebhookUrl = Setting::where('assistant_id', $assistantId)->where('key', 'omni_webhook_url')->value('value');
        $resumptionEnabled = Setting::where('assistant_id', $assistantId)->where('key', 'omni_resumption_enabled')->value('value') ?? '0';
        $resumptionStatusUrl = Setting::where('assistant_id', $assistantId)->where('key', 'omni_resumption_status_url')->value('value') ?? '';
        $resumptionIntervalMinutes = Setting::where('assistant_id', $assistantId)->where('key', 'omni_resumption_interval_minutes')->value('value') ?? '30';
        $resumptionMessagesRaw = Setting::where('assistant_id', $assistantId)->where('key', 'omni_resumption_messages')->value('value');
        $resumptionMessages = $resumptionMessagesRaw ? (json_decode($resumptionMessagesRaw, true) ?: []) : [];
        $resumptionClosingMessage = Setting::where('assistant_id', $assistantId)->where('key', 'omni_resumption_closing_message')->value('value') ?? '';

        $currentView = 'omni-resumption';

        return view('omni-resumption.index', compact(
            'assistant', 'omniWebhookUrl', 'resumptionEnabled', 'resumptionStatusUrl',
            'resumptionIntervalMinutes', 'resumptionMessages', 'resumptionClosingMessage', 'currentView'
        ));
    }

    private function updateOmniResumption(Request $request)
    {
        $assistantId = (int) $request->input('assistant_id');
        $request->validate([
            'omni_resumption_status_url' => 'nullable|string|max:2000',
            'omni_resumption_interval_minutes' => 'required|integer|min:1',
            'messages' => 'nullable|array',
            'messages.*' => 'nullable|string|max:1000',
            'closing_message' => 'nullable|string|max:1000',
        ]);

        $statusUrl = trim((string) $request->input('omni_resumption_status_url', ''));
        $messages = array_values(array_filter(array_map('trim', $request->input('messages', []))));
        $closingMessage = trim((string) $request->input('closing_message', ''));
        $enabled = $request->boolean('omni_resumption_enabled');

        if ($enabled && ($statusUrl === '' || empty($messages))) {
            return redirect("/?view=omni-resumption&assistant_id={$assistantId}")
                ->with('error', 'Pra ativar a retomada via Omni, informe a URL de consulta de status e cadastre pelo menos uma mensagem de tentativa preenchida.');
        }

        Setting::updateOrCreate(['assistant_id' => $assistantId, 'key' => 'omni_resumption_enabled'], ['value' => $enabled ? '1' : '0']);
        Setting::updateOrCreate(['assistant_id' => $assistantId, 'key' => 'omni_resumption_status_url'], ['value' => $statusUrl]);
        Setting::updateOrCreate(['assistant_id' => $assistantId, 'key' => 'omni_resumption_interval_minutes'], ['value' => (string) $request->input('omni_resumption_interval_minutes')]);
        Setting::updateOrCreate(['assistant_id' => $assistantId, 'key' => 'omni_resumption_messages'], ['value' => json_encode($messages)]);
        Setting::updateOrCreate(['assistant_id' => $assistantId, 'key' => 'omni_resumption_closing_message'], ['value' => $closingMessage]);

        return redirect("/?view=omni-resumption&assistant_id={$assistantId}")->with('success', 'Retomada via Omni salva!');
    }
}
