@extends('layouts.app')

@section('title', 'Chamada de Voz - ' . $assistant->name)

@section('content')
        <form action="/" method="POST" class="container mx-auto px-6 max-w-4xl flex flex-col h-[calc(100vh-8rem)] pt-4"
              x-data="{
                  isMeta: @js($assistant->whatsapp_provider === 'meta'),
                  enablingCalling: false,
                  enableCallingResult: null,
                  async enableMetaCalling() {
                      this.enablingCalling = true;
                      this.enableCallingResult = null;
                      try {
                          const res = await fetch('/', {
                              method: 'POST',
                              headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                              body: JSON.stringify({ action: 'meta_enable_calling', assistant_id: {{ $assistant->id }} }),
                          });
                          const data = await res.json();
                          if (res.ok && data.success) {
                              this.enableCallingResult = { ok: true, message: 'Chamadas habilitadas neste número!' };
                          } else {
                              this.enableCallingResult = { ok: false, message: data.message || 'Não foi possível habilitar as chamadas.' };
                          }
                      } catch (e) {
                          this.enableCallingResult = { ok: false, message: 'Erro de conexão ao habilitar chamadas.' };
                      } finally {
                          this.enablingCalling = false;
                      }
                  }
              }">
            @csrf

            <input type="hidden" name="view" value="voice-calling">
            <input type="hidden" name="action" value="update_voice_calling">
            <input type="hidden" name="assistant_id" value="{{ $assistant->id }}">

            <!-- CABEÇALHO FIXO -->
            <div class="shrink-0 bg-gray-50 py-4 mb-4 border-b border-gray-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="/?configure={{ $assistant->id }}" class="dark-btn-fix text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1.5 text-sm transition bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg border border-indigo-100 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg> Voltar
                    </a>
                    <div class="h-6 w-px bg-gray-300 hidden md:block"></div>
                    <div>
                        <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-indigo-500 shrink-0">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                            </svg>
                            Chamada de Voz — {{ $assistant->name }}
                        </h1>
                        <p class="text-xs text-gray-500 mt-0.5">Fase 1: liga a ponte entre a chamada de voz do WhatsApp e a infraestrutura de áudio. A IA ainda não conversa de verdade na ligação - isso é a próxima etapa, depois de validar a ligação ao vivo.</p>
                    </div>
                </div>

                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 px-6 rounded-lg text-xs transition shadow-sm flex items-center gap-2 shrink-0">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    Salvar
                </button>
            </div>

            <div class="flex-1 min-h-0 overflow-y-auto overflow-x-hidden custom-scroll pr-1 pb-8">

            @if($assistant->whatsapp_provider !== 'meta')
                <div class="bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 mb-6 text-xs text-amber-800">
                    Chamada de Voz só funciona com um número oficial da Meta conectado a este assistente. Conecte o WhatsApp oficial primeiro em Configurações Avançadas.
                </div>
            @endif

            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6 mb-6">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <h2 class="text-sm font-bold text-gray-800 flex items-center gap-1.5">
                        Atender ligações de voz
                        <svg class="w-4 h-4 text-gray-400 cursor-help shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <title>Quando ligado, toda ligação recebida no número da Meta deste assistente é conectada a uma sala de voz (LiveKit), que por enquanto só toca uma saudação fixa e encerra - prova de que a ponte funciona de ponta a ponta, antes de plugar a IA de verdade.</title>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                    </h2>
                    <label class="relative inline-flex items-center cursor-pointer shrink-0">
                        <input type="checkbox" name="voice_calling_enabled" value="1" class="sr-only peer" {{ $voiceCallingEnabled === '1' ? 'checked' : '' }} :disabled="!isMeta">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                    </label>
                </div>

                <p class="text-xs text-gray-500 mb-4">
                    Antes de ativar, a Meta exige que o número tenha as ligações de voz habilitadas e o horário de atendimento (call hours) configurado no Business Manager.
                </p>

                <button type="button" @click="enableMetaCalling()" :disabled="enablingCalling || !isMeta"
                        class="bg-white border border-indigo-200 text-indigo-700 hover:bg-indigo-50 font-semibold py-2 px-4 rounded-lg text-xs transition flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg x-show="enablingCalling" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path></svg>
                    <span x-text="enablingCalling ? 'Habilitando...' : 'Ativar chamadas na Meta'"></span>
                </button>

                <p x-show="enableCallingResult" class="text-xs mt-2" :class="enableCallingResult?.ok ? 'text-emerald-600' : 'text-red-600'" x-text="enableCallingResult?.message"></p>
            </div>

            </div>
        </form>
@endsection
