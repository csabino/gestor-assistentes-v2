<?php

namespace App\Http\Controllers;

use App\Models\Assistant;
use App\Models\Setting;
use Illuminate\Http\Request;

/**
 * Módulo "Chamada de Voz" (Fase 1 - prova de conceito da ponte Meta Calling API <->
 * LiveKit). Só liga/desliga o recurso por assistente; a IA de verdade respondendo na
 * ligação é a Fase 2, ainda não construída.
 */
class VoiceCallController extends Controller
{
    public function handle(Request $request)
    {
        if ($request->isMethod('post')) {
            $action = $request->input('action');
            if ($action === 'update_voice_calling') return $this->updateVoiceCalling($request);
        }

        $assistantId = (int) $request->query('assistant_id');
        $assistant = Assistant::findOrFail($assistantId);

        $voiceCallingEnabled = Setting::where('assistant_id', $assistantId)->where('key', 'voice_calling_enabled')->value('value') ?? '0';

        $currentView = 'voice-calling';

        return view('voice-calling.index', compact('assistant', 'voiceCallingEnabled', 'currentView'));
    }

    private function updateVoiceCalling(Request $request)
    {
        $assistantId = (int) $request->input('assistant_id');
        $assistant = Assistant::findOrFail($assistantId);
        $enabled = $request->boolean('voice_calling_enabled');

        if ($enabled && $assistant->whatsapp_provider !== 'meta') {
            return redirect("/?view=voice-calling&assistant_id={$assistantId}")
                ->with('error', 'A Chamada de Voz só funciona com um número oficial da Meta conectado a este assistente.');
        }

        Setting::updateOrCreate(['assistant_id' => $assistantId, 'key' => 'voice_calling_enabled'], ['value' => $enabled ? '1' : '0']);

        return redirect("/?view=voice-calling&assistant_id={$assistantId}")->with('success', 'Configuração de Chamada de Voz salva!');
    }
}
