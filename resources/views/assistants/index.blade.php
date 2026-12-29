@extends('layouts.app')

@section('title', 'Gestor de Assistentes IA')

@push('scripts')
    <script>
        function openChatPopup(id) {
            document.getElementById('chatPreviewFrame').src = '/chat/' + id;
            document.getElementById('chatPreviewModal').classList.remove('hidden');
        }

        function closeChatPopup() {
            document.getElementById('chatPreviewModal').classList.add('hidden');
            document.getElementById('chatPreviewFrame').src = 'about:blank';
        }

        function copyChatLink(id) {
            const url = window.location.origin + '/chat/' + id;
            navigator.clipboard.writeText(url).then(() => {
                alertModal('Link copiado!');
            }).catch(() => {
                alertModal('Não foi possível copiar o link.');
            });
        }
    </script>

    @if($configuring)
        <script>
            function saveScrollPosition() {
                const scrollArea = document.getElementById('mainContent');
                if (scrollArea) {
                    sessionStorage.setItem('scrollpos_config_{{ $configuring->id }}', scrollArea.scrollTop);
                }
            }

            document.addEventListener("DOMContentLoaded", function() {
                const key = 'scrollpos_config_{{ $configuring->id }}';
                const scrollpos = sessionStorage.getItem(key);
                if (scrollpos !== null) {
                    setTimeout(() => {
                        const scrollArea = document.getElementById('mainContent');
                        if (scrollArea) {
                            scrollArea.scrollTop = parseInt(scrollpos);
                        }
                    }, 50);
                    sessionStorage.removeItem(key);
                }
            });
        </script>
    @endif
@endpush

@section('content')
        <div class="container mx-auto px-6 sm:px-10 lg:px-16 max-w-6xl py-4">

            @if($currentView === 'equipe')
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                        <div class="border-b border-gray-100 pb-3 mb-6">
                            <h1 class="text-xl font-bold text-gray-800">Gestão de Departamentos & Agentes</h1>
                            <p class="text-xs text-gray-500 mt-1">Gerencie os setores de atendimento e a lista de agentes associados.</p>
                        </div>

                        <form action="/" method="POST" class="mb-8 bg-gray-50 p-4 rounded-xl border border-gray-200">
                            @csrf
                            <input type="hidden" name="action" value="store_department">
                            <label class="block text-[11px] font-bold text-gray-700 uppercase tracking-wide mb-2">Novo Departamento</label>
                            <div class="flex gap-3">
                                <input type="text" name="name" required placeholder="Ex: Suporte Técnico, Vendas..." class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-5 py-2.5 rounded-lg text-xs transition shadow-sm">Criar Departamento</button>
                            </div>
                        </form>

                        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
                            @forelse($departments as $dept)
                                <div class="bg-white border border-gray-200 rounded-xl p-5 shadow-sm space-y-4">
                                    <div class="flex justify-between items-center border-b border-gray-100 pb-2">
                                        <h3 class="font-bold text-gray-800 text-base flex items-center gap-2">
                                            <span class="w-2.5 h-2.5 bg-indigo-500 rounded-full"></span>
                                            {{ $dept->name }}
                                        </h3>
                                    </div>

                                    <form action="/" method="POST" class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50 p-3.5 rounded-lg border border-slate-200">
                                        @csrf
                                        <input type="hidden" name="action" value="store_agent">
                                        <input type="hidden" name="department_id" value="{{ $dept->id }}">
                                        <div class="sm:col-span-2">
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nome do Agente</label>
                                            <input type="text" name="name" required placeholder="Ex: Carlos Silva" class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs outline-none focus:border-indigo-500">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">E-mail Corporativo</label>
                                            <input type="email" name="email" required placeholder="carlos@empresa.com" class="w-full border border-slate-300 rounded-md px-3 py-2 text-xs outline-none focus:border-indigo-500">
                                        </div>
                                        <div class="flex items-end">
                                            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 rounded-md text-xs transition shadow-sm">
                                                Adicionar Agente
                                            </button>
                                        </div>
                                    </form>

                                    <div class="overflow-x-auto border border-gray-100 rounded-lg">
                                        <table class="w-full text-left text-xs border-collapse">
                                            <thead>
                                                <tr class="bg-gray-50 text-gray-500 border-b border-gray-100 uppercase text-[10px] tracking-wider">
                                                    <th class="py-2.5 px-4 font-semibold">Agente</th>
                                                    <th class="py-2.5 px-4 font-semibold">E-mail</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-50">
                                                @forelse($agents->where('department_id', $dept->id) as $agent)
                                                    <tr class="hover:bg-gray-50">
                                                        <td class="py-3 px-4 font-bold text-gray-800">{{ $agent->name }}</td>
                                                        <td class="py-3 px-4 text-gray-600 font-mono">{{ $agent->email }}</td>
                                                    </tr>
                                                @empty
                                                    <tr><td colspan="2" class="py-5 text-center text-gray-400 italic">Nenhum agente cadastrado neste departamento.</td></tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-full text-center py-12 text-gray-400">Nenhum departamento cadastrado ainda.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

            @elseif($currentView === 'agenda')
                <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                    <div class="border-b border-gray-100 pb-3 mb-6">
                        <h1 class="text-xl font-bold text-gray-800">Calendário e Agendamentos</h1>
                        <p class="text-xs text-gray-500 mt-1">Visualize e gerencie os compromissos agendados pelos assistentes virtuais.</p>
                    </div>
                    <div class="p-12 text-center border-2 border-dashed border-gray-200 rounded-xl bg-gray-50">
                        <svg class="w-12 h-12 text-indigo-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008z" /></svg>
                        <h3 class="font-bold text-gray-700 text-sm">Integração de Agendamentos Ativa</h3>
                        <p class="text-xs text-gray-400 mt-1">A grade horária está sincronizada com os assistentes virtuais.</p>
                    </div>
                </div>

            @elseif($configuring)
                @php
                    $metaAppId = \App\Models\Setting::getGlobal('meta_app_id', '');
                    $metaConfigId = \App\Models\Setting::getGlobal('meta_config_id', '');
                    $metaAppSecretSet = \App\Models\Setting::getGlobal('meta_app_secret') ? true : false;
                    $metaWebhookVerifyToken = \App\Models\Setting::getGlobal('meta_webhook_verify_token', '');
                @endphp
                <div x-data="{
                    renameModalOpen: false,
                    renameValue: @js($configuring->name),
                    companyValue: @js($configuring->company_name),
                    renameSaving: false,
                    renameError: null,

                    // Estado do modal Ver Base de Conhecimento - fica aqui (no escopo mais externo,
                    // nao dentro do form configForm) porque o modal em si e renderizado fora desse
                    // form no HTML; se ficasse no x-data do form, o modal nunca enxergaria essas
                    // variaveis (foi exatamente isso que quebrou na primeira tentativa).
                    kbModalOpen: false,
                    kbSortField: 'name',
                    kbSortDir: 'asc',
                    kbRows: [],
                    kbLoading: false,
                    docsCount: 0,
                    docsUploading: false,
                    selectedFiles: [],
                    get allSelected() { return this.selectedFiles.length === this.kbRows.length && this.kbRows.length > 0; },
                    async loadKbRows() {
                        this.kbLoading = true;
                        try {
                            const res = await fetch('/?action=knowledge_base_rows&assistant_id={{ $configuring->id ?? '' }}');
                            this.kbRows = await res.json();
                        } catch (e) {
                            this.kbRows = [];
                        } finally {
                            this.kbLoading = false;
                        }
                    },
                    kbSortedRows() {
                        const dir = this.kbSortDir === 'asc' ? 1 : -1;
                        const field = this.kbSortField;
                        return [...this.kbRows].sort((a, b) => {
                            let av, bv;
                            if (field === 'size') { av = a.size ?? -1; bv = b.size ?? -1; }
                            else if (field === 'crawled_at') { av = a.crawled_at_sort; bv = b.crawled_at_sort; }
                            else { av = (a[field] || '').toString().toLowerCase(); bv = (b[field] || '').toString().toLowerCase(); }
                            if (av < bv) return -1 * dir;
                            if (av > bv) return 1 * dir;
                            return 0;
                        });
                    },
                    toggleKbSort(field) {
                        if (this.kbSortField === field) {
                            this.kbSortDir = this.kbSortDir === 'asc' ? 'desc' : 'asc';
                        } else {
                            this.kbSortField = field;
                            this.kbSortDir = 'asc';
                        }
                    },
                    toggleAll() {
                        if (this.selectedFiles.length === this.kbRows.length) {
                            this.selectedFiles = [];
                        } else {
                            this.selectedFiles = this.kbRows.map(r => String(r.index));
                        }
                    },
                    async submitBulkDelete() {
                        if (this.selectedFiles.length === 0) return;
                        if (!(await confirmModal('Tem certeza que deseja apagar os ' + this.selectedFiles.length + ' itens selecionados?'))) return;
                        try {
                            const res = await fetch('/', {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                },
                                body: JSON.stringify({ assistant_id: {{ $configuring->id ?? 'null' }}, file_indexes: this.selectedFiles }),
                            });
                            const data = await res.json();
                            Alpine.store('toast').show(data.message || 'Fontes removidas.', res.ok ? 'success' : 'error');
                            this.selectedFiles = [];
                            await this.loadKbRows();
                        } catch (e) {
                            Alpine.store('toast').show('Erro ao remover as fontes selecionadas.', 'error');
                        }
                    },

                    async uploadDocs() {
                        const files = this.$refs.docsInput.files;
                        if (!files || files.length === 0) {
                            alertModal('Selecione ao menos um arquivo antes de anexar.');
                            return;
                        }
                        this.docsUploading = true;
                        try {
                            const formData = new FormData();
                            formData.append('_method', 'PUT');
                            formData.append('assistant_id', '{{ $configuring->id ?? '' }}');
                            for (const file of files) {
                                formData.append('documents[]', file);
                                formData.append('document_modified_at[]', file.lastModified);
                            }
                            const res = await fetch('/', {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                },
                                body: formData,
                            });
                            const data = await res.json();
                            Alpine.store('toast').show(data.message || 'Arquivos anexados.', res.ok ? 'success' : 'error');
                            this.$refs.docsInput.value = '';
                            this.docsCount = 0;
                            if (this.kbModalOpen) await this.loadKbRows();
                        } catch (e) {
                            Alpine.store('toast').show('Erro ao anexar arquivos.', 'error');
                        } finally {
                            this.docsUploading = false;
                        }
                    },

                    async deleteKbFile(index) {
                        if (!(await confirmModal('Remover esta fonte de conhecimento?'))) return;
                        try {
                            const res = await fetch('/', {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                },
                                body: JSON.stringify({ assistant_id: {{ $configuring->id ?? 'null' }}, file_index: index }),
                            });
                            const data = await res.json();
                            Alpine.store('toast').show(data.message || 'Arquivo removido.', res.ok ? 'success' : 'error');
                            await this.loadKbRows();
                        } catch (e) {
                            Alpine.store('toast').show('Erro ao remover o arquivo.', 'error');
                        }
                    },

                    async saveRename() {
                        this.renameSaving = true;
                        this.renameError = null;
                        try {
                            const res = await fetch('/assistants/{{ $configuring->id }}/rename', {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                },
                                body: JSON.stringify({ name: this.renameValue, company_name: this.companyValue }),
                            });
                            const json = await res.json();
                            if (!res.ok) {
                                this.renameError = json.errors ? Object.values(json.errors).flat().join(' ') : (json.message || 'Erro ao salvar.');
                                return;
                            }
                            window.location.reload();
                        } catch (e) {
                            this.renameError = 'Erro de conexão. Tente novamente.';
                        } finally {
                            this.renameSaving = false;
                        }
                    },

                    // Painel de botoes grandes (Personalidade/Conexao IA/Base de Conhecimento/Canal
                    // WhatsApp): cada um abre um modal. Todo o estado que essas secoes usam (que
                    // antes vivia no x-data do form configForm) foi trazido pra ca, porque os
                    // modais ficam fora do form no HTML - se o estado ficasse la dentro, os modais
                    // nunca enxergariam essas variaveis (mesmo problema que ja resolvemos com o
                    // modal Ver Base de Conhecimento).
                    personalidadeModalOpen: false,
                    conexaoModalOpen: false,
                    canalWhatsappModalOpen: false,
                    snapPersonalidade: '',
                    snapConexao: '',
                    snapCanal: '',

                    provider: '{{ $configuring->provider ?? 'openai' }}',
                    wa_provider: '{{ $configuring->whatsapp_provider ?? '' }}',
                    wa_url: '{{ $configuring->whatsapp_url ?? '' }}',
                    wa_instance: '{{ $configuring->whatsapp_instance ?? '' }}',
                    wa_token: '{{ $configuring->whatsapp_token ?? '' }}',
                    wa_waba_id: '{{ $configuring->whatsapp_waba_id ?? '' }}',
                    // Guarda o que está REALMENTE salvo no banco pra Meta, separado do wa_instance/wa_token
                    // do formulário - esses dois últimos são compartilhados com a UazAPI, então se o
                    // assistente já teve UazAPI configurada e o admin só troca o combo pra Meta sem
                    // conectar de verdade, wa_instance/wa_token ainda carregam os valores antigos da
                    // UazAPI e dariam falso positivo de Conectado via Meta.
                    savedWaProvider: '{{ $configuring->whatsapp_provider ?? '' }}',
                    savedWaInstance: '{{ $configuring->whatsapp_instance ?? '' }}',
                    savedWaToken: '{{ $configuring->whatsapp_token ?? '' }}',
                    metaConnecting: false,
                    // Passos do cadastro manual do numero (fora do popup, por causa do bug da Meta
                    // na tela SMS/Ligacao): null = nao esta em cadastro; 'add_number' -> 'choose_method'
                    // -> 'enter_code' -> null de novo quando termina.
                    metaPhoneStep: null,
                    metaPhoneSaving: false,
                    metaPhoneError: null,
                    metaNewPhoneNumberId: null,
                    metaNewPhoneCc: '',
                    metaNewPhoneNumber: '',
                    metaVerifiedName: '',
                    metaCodeMethod: null,
                    metaVerificationCode: '',
                    metaExistingNumbers: [],
                    metaLoadingNumbers: false,
                    metaStatusChecking: false,
                    metaStatusResult: null,
                    metaManualOpen: false,
                    metaManualSaving: false,
                    metaManualError: null,
                    metaManualPhoneNumberId: '',
                    metaManualAccessToken: '',
                    metaManualWabaId: '',
                    metaAppId: @js($metaAppId),
                    metaConfigId: @js($metaConfigId),
                    metaAppSecretSet: @js($metaAppSecretSet),
                    metaWebhookVerifyToken: @js($metaWebhookVerifyToken),
                    metaConfigEditing: !(@js($metaAppId) && @js($metaConfigId) && @js($metaAppSecretSet)),
                    metaConfigSaving: false,
                    metaConfigError: null,
                    metaConfigForm: {
                        meta_app_id: @js($metaAppId),
                        meta_app_secret: '',
                        meta_config_id: @js($metaConfigId),
                        meta_webhook_verify_token: @js($metaWebhookVerifyToken),
                    },
                    async saveMetaConfig() {
                        this.metaConfigSaving = true;
                        this.metaConfigError = null;
                        const fd = new FormData();
                        fd.append('meta_app_id', this.metaConfigForm.meta_app_id);
                        if (this.metaConfigForm.meta_app_secret) fd.append('meta_app_secret', this.metaConfigForm.meta_app_secret);
                        fd.append('meta_config_id', this.metaConfigForm.meta_config_id);
                        fd.append('meta_webhook_verify_token', this.metaConfigForm.meta_webhook_verify_token);
                        try {
                            const res = await fetch('/settings/environment', {
                                method: 'POST',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                },
                                body: fd,
                            });
                            const json = await res.json();
                            if (!res.ok) {
                                this.metaConfigError = json.errors ? Object.values(json.errors).flat().join(' ') : (json.message || 'Erro ao salvar.');
                                return;
                            }
                            this.metaAppId = json.meta_app_id;
                            this.metaConfigId = json.meta_config_id;
                            this.metaAppSecretSet = json.meta_app_secret_set;
                            this.metaWebhookVerifyToken = json.meta_webhook_verify_token;
                            this.metaConfigForm.meta_app_secret = '';
                            this.metaConfigEditing = false;
                            Alpine.store('toast').show('Configuração da Meta salva!', 'success');
                        } catch (e) {
                            this.metaConfigError = 'Erro de conexão. Tente novamente.';
                        } finally {
                            this.metaConfigSaving = false;
                        }
                    },

                    testing: false,
                    aiStatus: 'checking',
                    saving: false,
                    showWaModal: false,
                    showWebhookModal: new URLSearchParams(window.location.search).get('modal') === 'webhook',
                    showLeadModal: false,
                    leadFields: {{ json_encode($configuring->lead_fields) }},
                    systemPromptText: @js($configuring->system_prompt),

                    waLoading: false,
                    waResult: null,
                    pollAttempts: 0,
                    waStatus: 'checking',

                    websiteToCrawl: '',
                    crawling: false,
                    crawlProgressText: '',
                    crawlPercent: 0,

                    siteMenuUrl: '',
                    menuCrawling: false,
                    menuCrawlLog: [],
                    getApiKey() {
                        if (this.provider === 'openai') return document.querySelector('input[name=\'openai_api_key\']').value;
                        if (this.provider === 'gemini') return document.querySelector('input[name=\'gemini_api_key\']').value;
                        if (this.provider === 'anthropic') return document.querySelector('input[name=\'anthropic_api_key\']').value;
                        if (this.provider === 'grok') return document.querySelector('input[name=\'grok_api_key\']').value;
                        return '';
                    },

                    getWaParams() {
                        return {
                            assistant_id: '{{ $configuring->id ?? '' }}',
                            provider: this.wa_provider,
                            url: this.wa_url,
                            instance: this.wa_instance,
                            token: this.wa_token
                        };
                    },

                    async startCrawler() {
                        if (!this.websiteToCrawl) { alertModal('Por favor, digite a URL do site para importar.'); return; }

                        this.crawling = true;
                        this.crawlPercent = 5;
                        this.crawlProgressText = 'Mapeando as páginas internas do site...';

                        try {
                            const mapRes = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ action: 'map_site', website_url: this.websiteToCrawl })
                            });
                            const mapData = await mapRes.json();

                            if (!mapData.success || !mapData.urls || mapData.urls.length === 0) {
                                alertModal(mapData.message || 'Não foi possível mapear o site. Tente colocar uma URL específica.');
                                this.crawling = false;
                                return;
                            }

                            const urls = mapData.urls;
                            let count = 0;

                            for (const url of urls) {
                                count++;
                                this.crawlPercent = Math.round((count / urls.length) * 100);
                                this.crawlProgressText = `Salvando ${count} de ${urls.length}: ${url}`;

                                await fetch('/', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                    body: JSON.stringify({
                                        action: 'scrape_single_url',
                                        assistant_id: '{{ $configuring->id ?? '' }}',
                                        website_url: url
                                    })
                                });
                            }

                            this.crawlProgressText = 'Extração concluída! Recarregando...';
                            saveScrollPosition();
                            window.location.reload();

                        } catch (e) {
                            alertModal('Erro de conexão durante a extração.');
                            this.crawling = false;
                        }
                    },

                    async startMenuCrawler() {
                        if (!this.siteMenuUrl) { alertModal('Por favor, digite a URL do site para varrer.'); return; }

                        this.menuCrawling = true;
                        this.menuCrawlLog = [];

                        try {
                            const discoverRes = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ action: 'discover_site_menu', website_url: this.siteMenuUrl })
                            });
                            const discoverData = await discoverRes.json();

                            if (!discoverData.success) {
                                alertModal(discoverData.message || 'Não foi possível acessar o site.');
                                this.menuCrawling = false;
                                return;
                            }

                            const pages = [{ url: this.siteMenuUrl, menuPath: ['Home'] }];
                            for (const item of (discoverData.tree || [])) {
                                pages.push({ url: item.url, menuPath: ['Home', item.label] });
                                for (const child of (item.children || [])) {
                                    pages.push({ url: child.url, menuPath: ['Home', item.label, child.label] });
                                }
                            }

                            for (const page of pages) {
                                this.menuCrawlLog.push({ label: page.menuPath.join(' › '), status: 'pending' });
                                this.$nextTick(() => {
                                    if (this.$refs.menuCrawlLogBox) this.$refs.menuCrawlLogBox.scrollTop = this.$refs.menuCrawlLogBox.scrollHeight;
                                });

                                try {
                                    const pageRes = await fetch('/', {
                                        method: 'POST',
                                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                        body: JSON.stringify({ action: 'crawl_menu_page', assistant_id: '{{ $configuring->id ?? '' }}', website_url: page.url, menu_path: page.menuPath })
                                    });
                                    const pageData = await pageRes.json();
                                    this.menuCrawlLog[this.menuCrawlLog.length - 1].status = pageData.success ? 'ok' : 'fail';
                                } catch (e) {
                                    this.menuCrawlLog[this.menuCrawlLog.length - 1].status = 'fail';
                                }
                            }

                            this.menuCrawlLog.push({ label: 'Concluído! Recarregando...', status: 'done' });
                            saveScrollPosition();
                            setTimeout(() => window.location.reload(), 1200);
                        } catch (e) {
                            alertModal('Erro de conexão durante a varredura.');
                            this.menuCrawling = false;
                        }
                    },

                    async testConnection() {
                        this.testing = true;
                        try {
                            const response = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ action: 'test_ai', provider: this.provider, api_key: this.getApiKey() })
                            });
                            const result = await response.json();
                            this.aiStatus = result.success ? 'connected' : 'disconnected';
                            Alpine.store('toast').show(result.message, result.success ? 'success' : 'error');
                        } catch (e) {
                            this.aiStatus = 'disconnected';
                            Alpine.store('toast').show('Erro ao processar requisição.', 'error');
                        } finally {
                            this.testing = false;
                        }
                    },

                    async checkAiStatusSilent() {
                        this.aiStatus = 'checking';
                        try {
                            const response = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ action: 'test_ai', provider: this.provider, api_key: this.getApiKey() })
                            });
                            const result = await response.json();
                            this.aiStatus = result.success ? 'connected' : 'disconnected';
                        } catch (e) {
                            this.aiStatus = 'disconnected';
                        }
                    },

                    async saveConfig() {
                        if (this.saving) return;
                        this.saving = true;
                        try {
                            const form = document.getElementById('configForm');
                            const formData = new FormData(form);
                            const response = await fetch('/', {
                                method: 'POST',
                                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                                body: formData
                            });
                            const data = await response.json();
                            if (response.ok) {
                                Alpine.store('toast').show(data.message || 'Configurações atualizadas!', 'success');
                                // Depois de salvar, atualiza a foto do modal aberto - senao fechar logo em
                                // seguida pelo X acharia que ainda ha algo nao salvo (comparando com o estado
                                // de antes de clicar em Salvar) e perguntaria à toa se quer descartar.
                                if (this.personalidadeModalOpen) this.snapPersonalidade = this.snapshotForm(document.getElementById('personalidadeModalBody'));
                                if (this.conexaoModalOpen) this.snapConexao = this.snapshotForm(document.getElementById('conexaoModalBody'));
                                if (this.canalWhatsappModalOpen) this.snapCanal = this.snapshotForm(document.getElementById('canalWhatsappModalBody'));
                            } else {
                                Alpine.store('toast').show(data.message || 'Não foi possível salvar as configurações.', 'error');
                            }
                        } catch (e) {
                            Alpine.store('toast').show('Erro ao salvar configurações.', 'error');
                        } finally {
                            this.saving = false;
                        }
                    },

                    async checkWaStatusSilent() {
                        if (this.wa_provider === 'meta') {
                            this.waStatus = (this.savedWaProvider === 'meta' && this.savedWaInstance && this.savedWaToken) ? 'connected' : 'disconnected';
                            return;
                        }
                        if(!this.wa_provider || !this.wa_url || !this.wa_token) {
                            this.waStatus = 'disconnected';
                            return;
                        }
                        this.waStatus = 'checking';
                        try {
                            const response = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ action: 'status_whatsapp', ...this.getWaParams() })
                            });
                            const data = await response.json();
                            this.waStatus = data.connected ? 'connected' : 'disconnected';
                        } catch(e) {
                            this.waStatus = 'disconnected';
                        }
                    },

                    persistOpenModal(name, isOpen) {
                        const key = 'openmodal_config_' + {{ $configuring->id }};
                        if (isOpen) {
                            sessionStorage.setItem(key, name);
                        } else if (sessionStorage.getItem(key) === name) {
                            sessionStorage.removeItem(key);
                        }
                    },

                    restoreOpenModal() {
                        const key = 'openmodal_config_' + {{ $configuring->id }};
                        const saved = sessionStorage.getItem(key);
                        if (saved === 'personalidade') this.openModal('personalidadeModalOpen', 'personalidadeModalBody', 'snapPersonalidade');
                        if (saved === 'conexao') this.openModal('conexaoModalOpen', 'conexaoModalBody', 'snapConexao');
                        if (saved === 'canal') this.openModal('canalWhatsappModalOpen', 'canalWhatsappModalBody', 'snapCanal');
                        if (saved === 'kb') { this.kbModalOpen = true; this.loadKbRows(); }
                        this.$watch('personalidadeModalOpen', v => this.persistOpenModal('personalidade', v));
                        this.$watch('conexaoModalOpen', v => this.persistOpenModal('conexao', v));
                        this.$watch('canalWhatsappModalOpen', v => this.persistOpenModal('canal', v));
                        this.$watch('kbModalOpen', v => this.persistOpenModal('kb', v));
                    },

                    // Tira uma foto dos campos de dentro do modal (nome+valor de cada input/select/
                    // textarea) pra comparar depois - assim o X so recarrega direto se nada mudou; se
                    // mudou algo e nao foi salvo, confirma antes de descartar (window.location.reload()
                    // no X perderia a edicao sem aviso nenhum, senao).
                    snapshotForm(root) {
                        if (!root) return '';
                        return Array.from(root.querySelectorAll('input, select, textarea')).map(el => {
                            if (el.type === 'checkbox' || el.type === 'radio') return el.name + '=' + el.checked;
                            return (el.name || el.id) + '=' + el.value;
                        }).join('&');
                    },

                    openModal(prop, rootId, snapKey) {
                        this[prop] = true;
                        this.$nextTick(() => { this[snapKey] = this.snapshotForm(document.getElementById(rootId)); });
                    },

                    async confirmCloseModal(prop, rootId, snapKey, persistName) {
                        const current = this.snapshotForm(document.getElementById(rootId));
                        if (current !== (this[snapKey] ?? '')) {
                            const ok = await confirmModal('Você tem alterações não salvas aqui. Fechar mesmo assim e perder essas alterações?');
                            if (!ok) return;
                        }
                        this[prop] = false;
                        if (persistName) this.persistOpenModal(persistName, false);
                        window.location.reload();
                    },

                    async disconnectWa() {
                        if(!(await confirmModal('Tem certeza que deseja desconectar a sessão do WhatsApp?'))) return;
                        this.waStatus = 'checking';
                        try {
                            const response = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ action: 'disconnect_whatsapp', ...this.getWaParams() })
                            });
                            const data = await response.json();

                            if (data.success) {
                                this.waStatus = 'disconnected';
                                saveScrollPosition();
                                window.location.reload();
                            } else {
                                alertModal('A API não conseguiu desconectar: ' + (data.message || 'Erro desconhecido.'));
                                this.checkWaStatusSilent();
                            }
                        } catch(e) {
                            alertModal('Erro na requisição.');
                            this.checkWaStatusSilent();
                        }
                    },

                    loadFacebookSdk() {
                        if (window.FB) return Promise.resolve();
                        if (window.__fbSdkPromise) return window.__fbSdkPromise;
                        window.__fbSdkPromise = new Promise((resolve, reject) => {
                            window.fbAsyncInit = function() {
                                window.FB.init({ appId: window.__metaAppIdForSdk, cookie: true, xfbml: false, version: 'v21.0' });
                                resolve();
                            };
                            const script = document.createElement('script');
                            script.src = 'https://connect.facebook.net/pt_BR/sdk.js';
                            script.async = true;
                            script.defer = true;
                            script.onerror = () => reject(new Error('Falha ao carregar o SDK da Meta.'));
                            document.body.appendChild(script);
                        });
                        return window.__fbSdkPromise;
                    },

                    async startMetaConnect() {
                        if (!this.metaAppId || !this.metaConfigId) {
                            alertModal('Configure o App ID e o Configuration ID da Meta em Ambiente antes de conectar.');
                            return;
                        }
                        this.metaConnecting = true;
                        let signupData = null;

                        // Loga TODO evento do Embedded Signup (nao so o FINISH) no console - a Meta
                        // mudou o comportamento do popup varias vezes (changelog deprecia
                        // only_waba_sharing em 2025, junta tudo numa Configuration no v4...), entao
                        // em vez de assumir qual evento/formato vem, a gente observa o que chega de
                        // verdade e guarda qualquer dado parcial util (ex: so o waba_id, mesmo se o
                        // usuario cancelar ou a etapa de telefone travar no bug do SMS/Ligacao).
                        const onMessage = (event) => {
                            if (!event.origin.endsWith('facebook.com')) return;
                            try {
                                const data = JSON.parse(event.data);
                                if (data.type === 'WA_EMBEDDED_SIGNUP') {
                                    console.log('[Meta Embedded Signup]', data.event, data.data);
                                    if (data.data && (data.data.waba_id || data.data.phone_number_id)) {
                                        signupData = { ...(signupData || {}), ...data.data };
                                    }
                                }
                            } catch (e) { /* mensagens que não são JSON da Meta - ignora */ }
                        };
                        window.addEventListener('message', onMessage);

                        try {
                            window.__metaAppIdForSdk = this.metaAppId;
                            await this.loadFacebookSdk();

                            const authResponse = await new Promise((resolve) => {
                                window.FB.login((response) => resolve(response), {
                                    config_id: this.metaConfigId,
                                    response_type: 'code',
                                    override_default_response_type: true,
                                });
                            });

                            console.log('[Meta FB.login authResponse]', authResponse);
                            const code = authResponse?.authResponse?.code;
                            if (!code || !signupData?.waba_id) {
                                alertModal('Conexão cancelada ou incompleta. Veja o console (F12) pra detalhes do que a Meta retornou.');
                                return;
                            }

                            // Se a Configuration do Embedded Signup estiver no modo sem seleção de
                            // número (necessário pra fugir do bug da Meta na telinha de SMS/Ligação,
                            // que some rápido demais pra dar tempo de escolher), o popup devolve só o
                            // waba_id - cadastramos o número por fora, com nossas próprias telas.
                            if (!signupData.phone_number_id) {
                                const res = await fetch('/', {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                    body: JSON.stringify({
                                        action: 'meta_connect_waba',
                                        assistant_id: {{ $configuring->id }},
                                        code: code,
                                        waba_id: signupData.waba_id,
                                    }),
                                });
                                const data = await res.json();
                                if (res.ok && data.success) {
                                    this.wa_waba_id = signupData.waba_id;
                                    this.openMetaAddNumberStep();
                                }
                                Alpine.store('toast').show(data.message || 'Erro ao conectar.', (res.ok && data.success) ? 'success' : 'error');
                                return;
                            }

                            const res = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({
                                    action: 'meta_connect',
                                    assistant_id: {{ $configuring->id }},
                                    code: code,
                                    phone_number_id: signupData.phone_number_id,
                                    waba_id: signupData.waba_id,
                                }),
                            });
                            const data = await res.json();
                            if (res.ok && data.success) {
                                this.wa_instance = signupData.phone_number_id;
                                this.wa_waba_id = signupData.waba_id;
                                this.wa_token = 'ok';
                                this.savedWaProvider = 'meta';
                                this.savedWaInstance = signupData.phone_number_id;
                                this.savedWaToken = 'ok';
                                this.waStatus = 'connected';
                            }
                            Alpine.store('toast').show(data.message || 'Erro ao conectar.', (res.ok && data.success) ? 'success' : 'error');
                        } catch (e) {
                            Alpine.store('toast').show('Erro ao conectar com a Meta.', 'error');
                        } finally {
                            window.removeEventListener('message', onMessage);
                            this.metaConnecting = false;
                        }
                    },

                    // Abre o passo de cadastro de numero ja carregando os numeros que porventura
                    // existam no WABA (o popup da Meta pode ter adicionado um numero sem concluir a
                    // verificacao, por causa do bug do SMS/Ligacao - adicionar e verificar sao passos
                    // separados na API, entao o numero pode ja estar la, so pendente).
                    async openMetaAddNumberStep() {
                        this.metaPhoneStep = 'add_number';
                        this.metaPhoneError = null;
                        this.metaLoadingNumbers = true;
                        try {
                            const res = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ action: 'meta_list_phone_numbers', assistant_id: {{ $configuring->id }} }),
                            });
                            const data = await res.json();
                            this.metaExistingNumbers = (res.ok && data.success) ? (data.numbers || []) : [];
                        } catch (e) {
                            this.metaExistingNumbers = [];
                        } finally {
                            this.metaLoadingNumbers = false;
                        }
                    },

                    // Retoma a verificacao de um numero que o popup ja deixou cadastrado (pendente),
                    // sem precisar cadastrar de novo - vai direto pro passo de escolher SMS/Ligacao.
                    useExistingMetaNumber(number) {
                        this.metaNewPhoneNumberId = number.id;
                        this.metaPhoneStep = 'choose_method';
                    },

                    // Diagnostico: consulta o status real do numero direto na Meta (status,
                    // name_status, code_verification_status, quality_rating) - pra ver exatamente
                    // por que o WhatsApp Manager mostra Pendente, em vez de adivinhar. Nao existe
                    // nenhum passo de API alem do register() pra ativar - o status muda sozinho
                    // conforme a Meta termina a revisao do nome/emissao do certificado.
                    async checkMetaPhoneStatusLive() {
                        this.metaStatusChecking = true;
                        try {
                            const res = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ action: 'meta_check_phone_status', assistant_id: {{ $configuring->id }} }),
                            });
                            const data = await res.json();
                            if (res.ok && data.success) {
                                this.metaStatusResult = data;
                            } else {
                                Alpine.store('toast').show(data.message || 'Erro ao consultar status.', 'error');
                            }
                        } catch (e) {
                            Alpine.store('toast').show('Erro de conexão ao consultar status.', 'error');
                        } finally {
                            this.metaStatusChecking = false;
                        }
                    },

                    // Conexao manual colando credenciais prontas - pro numero de teste gratuito da
                    // Meta (tela Etapa 1. Experimente do App Review), que ja vem pre-verificado e
                    // funciona com Standard Access, sem precisar passar pelo popup nem pelo cadastro
                    // manual de numero novo.
                    async connectMetaManualSubmit() {
                        if (!this.metaManualPhoneNumberId || !this.metaManualAccessToken) {
                            this.metaManualError = 'Preencha ao menos o Phone Number ID e o Access Token.';
                            return;
                        }
                        this.metaManualSaving = true;
                        this.metaManualError = null;
                        try {
                            const res = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({
                                    action: 'meta_connect_manual',
                                    assistant_id: {{ $configuring->id }},
                                    phone_number_id: this.metaManualPhoneNumberId,
                                    access_token: this.metaManualAccessToken,
                                    waba_id: this.metaManualWabaId,
                                }),
                            });
                            const data = await res.json();
                            if (!res.ok || !data.success) {
                                this.metaManualError = data.message || 'Não foi possível conectar manualmente.';
                                return;
                            }
                            this.wa_instance = this.metaManualPhoneNumberId;
                            this.wa_token = 'ok';
                            if (this.metaManualWabaId) this.wa_waba_id = this.metaManualWabaId;
                            this.savedWaProvider = 'meta';
                            this.savedWaInstance = this.metaManualPhoneNumberId;
                            this.savedWaToken = 'ok';
                            this.waStatus = 'connected';
                            this.metaManualOpen = false;
                            Alpine.store('toast').show(data.message || 'Número conectado!', 'success');
                        } catch (e) {
                            this.metaManualError = 'Erro de conexão. Tente novamente.';
                        } finally {
                            this.metaManualSaving = false;
                        }
                    },

                    // Passo 1: cadastra o numero novo no WABA ja conectado.
                    async submitMetaPhoneNumber() {
                        if (!this.metaNewPhoneCc || !this.metaNewPhoneNumber || !this.metaVerifiedName) {
                            this.metaPhoneError = 'Preencha todos os campos.';
                            return;
                        }
                        this.metaPhoneSaving = true;
                        this.metaPhoneError = null;
                        try {
                            const res = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({
                                    action: 'meta_add_phone_number',
                                    assistant_id: {{ $configuring->id }},
                                    cc: this.metaNewPhoneCc,
                                    phone_number: this.metaNewPhoneNumber,
                                    verified_name: this.metaVerifiedName,
                                }),
                            });
                            const data = await res.json();
                            if (!res.ok || !data.success) {
                                this.metaPhoneError = data.message || 'Não foi possível cadastrar esse número.';
                                return;
                            }
                            this.metaNewPhoneNumberId = data.phone_number_id;
                            this.metaPhoneStep = 'choose_method';
                        } catch (e) {
                            this.metaPhoneError = 'Erro de conexão. Tente novamente.';
                        } finally {
                            this.metaPhoneSaving = false;
                        }
                    },

                    // Passo 2: pede o codigo por SMS ou ligacao - sem pressa nenhuma de tempo,
                    // diferente da telinha com bug do popup da Meta.
                    async chooseMetaCodeMethod(method) {
                        this.metaCodeMethod = method;
                        this.metaPhoneSaving = true;
                        this.metaPhoneError = null;
                        try {
                            const res = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({
                                    action: 'meta_request_code',
                                    assistant_id: {{ $configuring->id }},
                                    phone_number_id: this.metaNewPhoneNumberId,
                                    code_method: method,
                                }),
                            });
                            const data = await res.json();
                            if (!res.ok || !data.success) {
                                this.metaPhoneError = data.message || 'Não foi possível enviar o código.';
                                return;
                            }
                            this.metaPhoneStep = 'enter_code';
                        } catch (e) {
                            this.metaPhoneError = 'Erro de conexão. Tente novamente.';
                        } finally {
                            this.metaPhoneSaving = false;
                        }
                    },

                    // Passo 3: confirma o codigo recebido - o backend ja faz o register() junto.
                    async submitMetaVerificationCode() {
                        if (!this.metaVerificationCode) {
                            this.metaPhoneError = 'Digite o código recebido.';
                            return;
                        }
                        this.metaPhoneSaving = true;
                        this.metaPhoneError = null;
                        try {
                            const res = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({
                                    action: 'meta_verify_code',
                                    assistant_id: {{ $configuring->id }},
                                    phone_number_id: this.metaNewPhoneNumberId,
                                    code: this.metaVerificationCode,
                                }),
                            });
                            const data = await res.json();
                            if (!res.ok || !data.success) {
                                this.metaPhoneError = data.message || 'Código inválido ou expirado.';
                                return;
                            }
                            this.wa_instance = this.metaNewPhoneNumberId;
                            this.wa_token = 'ok';
                            this.savedWaProvider = 'meta';
                            this.savedWaInstance = this.metaNewPhoneNumberId;
                            this.savedWaToken = 'ok';
                            this.waStatus = 'connected';
                            this.metaPhoneStep = null;
                            Alpine.store('toast').show(data.message || 'Número conectado!', 'success');
                        } catch (e) {
                            this.metaPhoneError = 'Erro de conexão. Tente novamente.';
                        } finally {
                            this.metaPhoneSaving = false;
                        }
                    },

                    async startWaConnection() {
                        this.showWaModal = true;
                        this.pollAttempts = 0;
                        this.waResult = null;
                        await this.runWaPoll();
                    },

                    async runWaPoll() {
                        if (!this.showWaModal) return;
                        if (!this.waResult || (!this.waResult.qr && !this.waResult.connected)) this.waLoading = true;

                        const hasQr = !!(this.waResult && this.waResult.qr);

                        try {
                            const response = await fetch('/', {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                                body: JSON.stringify({ action: 'test_whatsapp', has_qr: hasQr, ...this.getWaParams() })
                            });
                            const data = await response.json();

                            if (hasQr && !data.connected) {
                                data.qr = this.waResult.qr;
                            }
                            this.waResult = data;

                            if (data.connected) {
                                this.waStatus = 'connected';
                            } else if (data.success && this.pollAttempts < 20 && this.showWaModal) {
                                this.pollAttempts++;
                                setTimeout(() => {
                                    if (this.showWaModal) this.runWaPoll();
                                }, 3000);
                            }
                        } catch (e) {
                        } finally {
                            this.waLoading = false;
                        }
                    },

                    closeWebhookModal() {
                        this.showWebhookModal = false;
                        window.history.replaceState(null, '', '/?configure={{ $configuring->id }}');
                    }
                }" x-init="checkWaStatusSilent(); checkAiStatusSilent(); restoreOpenModal()">
                <div class="sticky top-0 z-10 bg-gray-50 py-2 mb-3 border-b border-gray-200 flex flex-col md:flex-row items-center justify-between gap-3">
                    <div class="flex items-center gap-4">
                        <a href="/" class="dark-btn-fix text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1.5 text-sm transition bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg border border-indigo-100">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg> Voltar
                        </a>
                        <div class="h-6 w-px bg-gray-300 hidden md:block"></div>
                        <div>
                            <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                                {{ $configuring->name }}
                                <button type="button" @click="renameValue = @js($configuring->name); companyValue = @js($configuring->company_name); renameError = null; renameModalOpen = true" title="Editar assistente" class="text-gray-400 hover:text-indigo-600 p-1 rounded-md hover:bg-indigo-50 transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125" /></svg>
                                </button>
                                <button type="button" title="Testar Chat Público" onclick="openChatPopup({{ $configuring->id }})" class="text-gray-400 hover:text-indigo-600 p-1 rounded-md hover:bg-indigo-50 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.522 1.522 0 011.037-.443 48.282 48.282 0 005.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" /></svg>
                                </button>
                                <button type="button" title="Copiar link do chat" onclick="copyChatLink({{ $configuring->id }})" class="text-gray-400 hover:text-indigo-600 p-1 rounded-md hover:bg-indigo-50 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 011.927-.184" /></svg>
                                </button>
                                <a href="/?configure={{ $configuring->id }}&conversations_id={{ $configuring->id }}" title="Conversas" class="text-gray-400 hover:text-indigo-600 p-1 rounded-md hover:bg-indigo-50 transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.573 16.49 16.638 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                </a>
                            </h1>
                            @if($configuring->company_name)
                                <p class="text-xs text-gray-500 font-medium">{{ $configuring->company_name }}</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3 w-full md:w-auto">
                        @php
                            $currentStatus = $configuring->status ?? ($configuring->is_active ? 'active' : 'inactive');
                            $statusMeta = [
                                'active' => ['label' => 'Ativo', 'classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100', 'dot' => 'fill-emerald-500'],
                                'inactive' => ['label' => 'Inativo', 'classes' => 'bg-gray-100 text-gray-600 border-gray-300 hover:bg-gray-200', 'dot' => 'fill-gray-400'],
                                'maintenance' => ['label' => 'Manutenção', 'classes' => 'bg-amber-50 text-amber-700 border-amber-200 hover:bg-amber-100', 'dot' => 'fill-amber-500'],
                            ];
                        @endphp
                        <div x-data="{ statusMenuOpen: false }" class="relative flex-1 md:flex-none">
                            <button type="button" @click="statusMenuOpen = !statusMenuOpen" class="w-full md:w-auto text-sm px-4 py-2 rounded-lg font-semibold transition border flex justify-center items-center gap-2 {{ $statusMeta[$currentStatus]['classes'] }}">
                                <svg class="w-2.5 h-2.5 {{ $statusMeta[$currentStatus]['dot'] }}" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3" /></svg>
                                {{ $statusMeta[$currentStatus]['label'] }}
                                <svg class="w-3.5 h-3.5 opacity-60" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" /></svg>
                            </button>
                            <div x-show="statusMenuOpen" x-cloak x-transition @click.away="statusMenuOpen = false" class="absolute right-0 md:left-0 mt-1 w-44 bg-white rounded-lg shadow-lg border border-gray-200 z-20 overflow-hidden">
                                @foreach($statusMeta as $statusKey => $meta)
                                    @if($statusKey !== $currentStatus)
                                        <form action="/" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="assistant_id" value="{{ $configuring->id }}">
                                            <input type="hidden" name="from_config" value="1">
                                            <input type="hidden" name="status" value="{{ $statusKey }}">
                                            <button type="submit" onclick="saveScrollPosition()" class="w-full text-left text-sm px-4 py-2 hover:bg-gray-50 transition flex items-center gap-2 text-gray-700">
                                                <svg class="w-2.5 h-2.5 {{ $meta['dot'] }}" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3" /></svg>
                                                {{ $meta['label'] }}
                                            </button>
                                        </form>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div id="configScrollArea">
                <form id="configForm" action="/" method="POST" enctype="multipart/form-data" onsubmit="saveScrollPosition()">
                    @csrf @method('PUT')
                    <input type="hidden" name="assistant_id" value="{{ $configuring->id }}">

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-3">
                        <button type="button" @click="openModal('personalidadeModalOpen', 'personalidadeModalBody', 'snapPersonalidade')" class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2">
                            <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z" /></svg>
                                <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white {{ trim($configuring->system_prompt ?? '') !== '' ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                            </span>
                            <span class="font-bold text-gray-800 text-sm">Personalidade e Prompt</span>
                        </button>

                        <button type="button" @click="kbModalOpen = true; loadKbRows()" class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2">
                            <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 00-1.883 2.542l.857 6a2.25 2.25 0 002.227 1.932H19.05a2.25 2.25 0 002.227-1.932l.857-6a2.25 2.25 0 00-1.883-2.542m-16.5 0V6A2.25 2.25 0 016 3.75h3.879a1.5 1.5 0 011.06.44l2.122 2.12a1.5 1.5 0 001.06.44H18A2.25 2.25 0 0120.25 9v.776" /></svg>
                                <span class="absolute -top-1 -right-1 min-w-[1.1rem] h-[1.1rem] px-1 rounded-full border-2 border-white dark:border-gray-800 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100 text-[9px] font-bold flex items-center justify-center shadow-sm">{{ count($configuring->knowledge_files ?? []) }}</span>
                            </span>
                            <span class="font-bold text-gray-800 text-sm">Base de Conhecimento</span>
                        </button>

                        <button type="button" @click="openModal('conexaoModalOpen', 'conexaoModalBody', 'snapConexao')" class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2">
                            <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25zm.75-12h9v9h-9v-9z" /></svg>
                                <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white" :class="aiStatus === 'connected' ? 'bg-emerald-500' : (aiStatus === 'disconnected' ? 'bg-red-500' : 'bg-gray-300 animate-pulse')"></span>
                            </span>
                            <span class="font-bold text-gray-800 text-sm">Conexão IA</span>
                        </button>

                        <button type="button" @click="openModal('canalWhatsappModalOpen', 'canalWhatsappModalBody', 'snapCanal')" class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2">
                            <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884M20.52 3.449C18.24 1.245 15.24 0 12.045 0 5.463 0 .104 5.36.101 11.943c0 2.104.549 4.157 1.595 5.965L0 24l6.335-1.652a11.882 11.882 0 005.71 1.447h.005c6.582 0 11.94-5.36 11.943-11.943a11.86 11.86 0 00-3.473-8.403" /></svg>
                                <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white" :class="waStatus === 'connected' ? 'bg-emerald-500' : (waStatus === 'disconnected' ? 'bg-red-500' : 'bg-gray-300 animate-pulse')"></span>
                            </span>
                            <span class="font-bold text-gray-800 text-sm">Canal WhatsApp</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mb-4">
                        <a href="/?view=settings&assistant_id={{ $configuring->id }}" class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2">
                            <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085" />
                                </svg>
                                <span class="absolute -top-1 -right-1 min-w-[1.1rem] h-[1.1rem] px-1 rounded-full border-2 border-white dark:border-gray-800 bg-white dark:bg-gray-700 text-gray-700 dark:text-gray-100 text-[9px] font-bold flex items-center justify-center shadow-sm">5</span>
                            </span>
                            <span class="font-bold text-gray-800 text-sm">Configurações Avançadas</span>
                        </a>

                        @php
                            $automationActive = \App\Models\Setting::where('assistant_id', $configuring->id)
                                ->where('key', 'automation_enabled')
                                ->value('value') === '1';
                        @endphp
                        <a href="/?view=automation&assistant_id={{ $configuring->id }}" class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2">
                            <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                                </svg>
                                <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white {{ $automationActive ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                            </span>
                            <span class="font-bold text-gray-800 text-sm">Automação</span>
                        </a>

                        @php
                            $omniIntegrationConfigured = trim((string) \App\Models\Setting::where('assistant_id', $configuring->id)
                                ->where('key', 'omni_webhook_url')->value('value')) !== '';
                        @endphp
                        <a href="{{ $omniIntegrationConfigured ? '/?view=omni-resumption&assistant_id=' . $configuring->id : '#' }}"
                           @if(!$omniIntegrationConfigured) @click.prevent="alertModal('Configure a URL do Webhook Omni em Configurações Avançadas primeiro.')" @endif
                           class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2 {{ $omniIntegrationConfigured ? '' : 'opacity-60' }}">
                            <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                                <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white {{ $omniIntegrationConfigured ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                            </span>
                            <span class="font-bold text-gray-800 text-sm">Retomada via Omni</span>
                        </a>

                        @php
                            $voiceCallingIsMeta = $configuring->whatsapp_provider === 'meta';
                            $voiceCallingActive = \App\Models\Setting::where('assistant_id', $configuring->id)
                                ->where('key', 'voice_calling_enabled')->value('value') === '1';
                        @endphp
                        <a href="{{ $voiceCallingIsMeta ? '/?view=voice-calling&assistant_id=' . $configuring->id : '#' }}"
                           @if(!$voiceCallingIsMeta) @click.prevent="alertModal('Chamada de Voz só funciona com um número oficial da Meta conectado a este assistente.')" @endif
                           class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2 {{ $voiceCallingIsMeta ? '' : 'opacity-60' }}">
                            <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                </svg>
                                <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white {{ $voiceCallingActive ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                            </span>
                            <span class="font-bold text-gray-800 text-sm">Chamada de Voz</span>
                        </a>
                    </div>

                    <!-- MODAL PERSONALIDADE E PROMPT -->
                    <div x-show="personalidadeModalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                        <div @click.away="if (!showLeadModal && !$store.alertDialog.visible && !$store.confirmDialog.visible) personalidadeModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-3xl w-full max-h-[85vh] flex flex-col relative border border-slate-200">
                            <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                                <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-indigo-500"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09zM18.259 8.715L18 9.75l-.259-1.035a3.375 3.375 0 00-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 002.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 002.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 00-2.456 2.456z" /></svg>
                                    Personalidade e Prompt
                                </h3>
                                <button type="button" @click="confirmCloseModal('personalidadeModalOpen', 'personalidadeModalBody', 'snapPersonalidade', 'personalidade')" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                            <div id="personalidadeModalBody" class="flex-1 min-h-0 min-w-0 overflow-y-auto overflow-x-hidden p-5">
                                <div class="flex items-center justify-end mb-2">
                                    <button type="button" x-on:click="showLeadModal = true" class="dark-btn-fix bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold py-1.5 px-3 rounded-lg border border-indigo-200 flex items-center gap-1.5 transition">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                                        Campos de Qualificação
                                    </button>
                                </div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Instruções do Sistema</label>
                                <div class="grid w-full min-w-0">
                                    <textarea form="configForm" name="system_prompt" x-model="systemPromptText"
                                        class="[grid-area:1/1] w-full min-w-0 min-h-[160px] border border-gray-300 rounded-lg p-3 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent resize-none overflow-hidden" placeholder="Ex: Você é um vendedor especializado na loja X..."></textarea>
                                    <div class="[grid-area:1/1] invisible min-w-0 min-h-[160px] whitespace-pre-wrap break-words border border-transparent p-3 text-sm" x-text="systemPromptText + ' '"></div>
                                </div>
                                <div class="h-4"></div>
                            </div>
                            <div class="flex justify-end p-4 border-t border-gray-100 shrink-0">
                                <button type="button" @click="saveConfig()" :disabled="saving" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition text-sm flex items-center gap-2">
                                    <svg x-show="!saving" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                    <span x-show="saving" class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                                    <span x-text="saving ? 'Salvando...' : 'Salvar'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL CONEXAO IA -->
                    <div x-show="conexaoModalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                        <div @click.away="if (!$store.alertDialog.visible && !$store.confirmDialog.visible) conexaoModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-md w-full max-h-[85vh] flex flex-col relative border border-slate-200">
                            <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                                <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-indigo-500"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 3v1.5M4.5 8.25H3m18 0h-1.5M4.5 12H3m18 0h-1.5m-15 3.75H3m18 0h-1.5M8.25 19.5V21M12 3v1.5m0 15V21m3.75-18v1.5m0 15V21m-9-1.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25zm.75-12h9v9h-9v-9z" /></svg>
                                    Conexão IA
                                </h3>
                                <button type="button" @click="confirmCloseModal('conexaoModalOpen', 'conexaoModalBody', 'snapConexao', 'conexao')" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                            <div id="conexaoModalBody" class="flex-1 min-h-0 overflow-auto p-5">
                                <div class="flex justify-end mb-3">
                                    <button type="button" x-on:click="testConnection()" :disabled="testing" class="dark-btn-fix text-xs font-bold py-1.5 px-3 rounded-lg border flex items-center shrink-0 transition"
                                        :class="testing || aiStatus === 'checking' ? 'bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border-indigo-200' : (aiStatus === 'connected' ? 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-red-50 hover:bg-red-100 text-red-600 border-red-200')">
                                        <span x-text="testing ? '⌛ Testando...' : (aiStatus === 'checking' ? '⌛ Verificando...' : (aiStatus === 'connected' ? '✅ Ativo' : '❌ Inativo - Testar'))"></span>
                                    </button>
                                </div>

                                <div class="flex gap-3 mb-4">
                                    <div class="flex-1">
                                        <label class="block text-[11px] font-semibold text-gray-700 mb-1">Provedor</label>
                                        <select form="configForm" name="provider" x-model="provider" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs focus:ring-2 focus:ring-indigo-500">
                                            <option value="openai">OpenAI</option>
                                            <option value="gemini">Google</option>
                                            <option value="anthropic">Anthropic</option>
                                            <option value="grok">xAI</option>
                                        </select>
                                    </div>
                                    <div class="w-24">
                                        <label class="block text-[11px] font-semibold text-gray-700 mb-1" title="Mensagens lembradas">Contexto</label>
                                        <input form="configForm" type="number" name="context_limit" value="{{ $configuring->context_limit ?? 12 }}" min="2" max="50" class="w-full border border-gray-300 rounded-lg p-2 text-xs text-center focus:ring-2 focus:ring-indigo-500">
                                    </div>
                                </div>

                                <div x-show="provider === 'openai'" x-transition>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Modelo da OpenAI</label>
                                    <select form="configForm" name="model" :disabled="provider !== 'openai'" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs mb-4">
                                        <option value="gpt-4o-mini" {{ $configuring->model == 'gpt-4o-mini' ? 'selected' : '' }}>GPT-4o Mini (Rápido/Barato)</option>
                                        <option value="gpt-4o" {{ $configuring->model == 'gpt-4o' ? 'selected' : '' }}>GPT-4o (Avançado)</option>
                                    </select>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">OpenAI API Key</label>
                                    <input form="configForm" type="password" name="openai_api_key" value="{{ $configuring->openai_api_key }}" placeholder="sk-..." class="w-full border border-gray-300 rounded-lg p-2.5 text-xs">
                                </div>

                                <div x-show="provider === 'gemini'" x-transition style="display: none;">
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Modelo do Google</label>
                                    <select form="configForm" name="model" :disabled="provider !== 'gemini'" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs mb-4">
                                        <option value="gemini-1.5-flash" {{ $configuring->model == 'gemini-1.5-flash' ? 'selected' : '' }}>Gemini 1.5 Flash</option>
                                        <option value="gemini-1.5-pro" {{ $configuring->model == 'gemini-1.5-pro' ? 'selected' : '' }}>Gemini 1.5 Pro</option>
                                    </select>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Gemini API Key</label>
                                    <input form="configForm" type="password" name="gemini_api_key" value="{{ $configuring->gemini_api_key }}" placeholder="AIza..." class="w-full border border-gray-300 rounded-lg p-2.5 text-xs">
                                </div>

                                <div x-show="provider === 'anthropic'" x-transition style="display: none;">
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Modelo do Claude</label>
                                    <select form="configForm" name="model" :disabled="provider !== 'anthropic'" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs mb-4">
                                        <option value="claude-3-haiku" {{ $configuring->model == 'claude-3-haiku' ? 'selected' : '' }}>Claude 3 Haiku</option>
                                        <option value="claude-3.5-sonnet" {{ $configuring->model == 'claude-3.5-sonnet' ? 'selected' : '' }}>Claude 3.5 Sonnet</option>
                                    </select>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Anthropic API Key</label>
                                    <input form="configForm" type="password" name="anthropic_api_key" value="{{ $configuring->anthropic_api_key }}" placeholder="sk-ant-..." class="w-full border border-gray-300 rounded-lg p-2.5 text-xs">
                                </div>

                                <div x-show="provider === 'grok'" x-transition style="display: none;">
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Modelo do Grok</label>
                                    <select form="configForm" name="model" :disabled="provider !== 'grok'" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs mb-4">
                                        <option value="grok-2-mini" {{ $configuring->model == 'grok-2-mini' ? 'selected' : '' }}>Grok 2 Mini</option>
                                        <option value="grok-2" {{ $configuring->model == 'grok-2' ? 'selected' : '' }}>Grok 2</option>
                                    </select>
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">xAI API Key</label>
                                    <input form="configForm" type="password" name="grok_api_key" value="{{ $configuring->grok_api_key }}" placeholder="xai-..." class="w-full border border-gray-300 rounded-lg p-2.5 text-xs">
                                </div>
                            </div>
                            <div class="flex justify-end p-4 border-t border-gray-100 shrink-0">
                                <button type="button" @click="saveConfig()" :disabled="saving" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition text-sm flex items-center gap-2">
                                    <svg x-show="!saving" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                    <span x-show="saving" class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                                    <span x-text="saving ? 'Salvando...' : 'Salvar'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL CANAL WHATSAPP -->
                    <div x-show="canalWhatsappModalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                        <div @click.away="if (!showWebhookModal && !showWaModal && !metaConfigEditing && !metaManualOpen && !metaPhoneStep && !$store.alertDialog.visible && !$store.confirmDialog.visible) canalWhatsappModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-xl w-full max-h-[85vh] flex flex-col relative border border-slate-200">
                            <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                                <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-emerald-500"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884M20.52 3.449C18.24 1.245 15.24 0 12.045 0 5.463 0 .104 5.36.101 11.943c0 2.104.549 4.157 1.595 5.965L0 24l6.335-1.652a11.882 11.882 0 005.71 1.447h.005c6.582 0 11.94-5.36 11.943-11.943a11.86 11.86 0 00-3.473-8.403" /></svg>
                                    Canal: WhatsApp
                                    <button type="button" x-show="wa_provider !== ''" x-cloak x-on:click="showWebhookModal = true" class="ml-1 bg-slate-100 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 border border-slate-200 hover:border-indigo-200 px-2 py-1 rounded-md transition text-xs font-medium flex items-center gap-1 shadow-sm" title="Diagnóstico e Webhook">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.27 1.06-.12 1.451l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.27-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.149-.894z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </button>
                                </h3>
                                <button type="button" @click="confirmCloseModal('canalWhatsappModalOpen', 'canalWhatsappModalBody', 'snapCanal', 'canal')" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                            <div id="canalWhatsappModalBody" class="flex-1 min-h-0 overflow-auto p-5">
                                <div class="sticky top-0 z-10 bg-white pb-3 mb-3 border-b border-gray-100">
                                    <div class="flex items-center justify-between gap-2 flex-wrap mb-3" x-show="wa_provider !== ''" x-cloak>
                                        <div class="flex items-center gap-1.5">
                                            <span x-show="waStatus === 'checking'" class="text-[9px] uppercase font-bold px-1.5 py-0.5 rounded-full bg-gray-100 text-gray-500 animate-pulse border border-gray-200">Verificando...</span>
                                            <span x-show="waStatus === 'connected'" class="text-[9px] uppercase font-bold px-1.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600 flex items-center gap-1 border border-emerald-200 shadow-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>Conectado
                                            </span>
                                            <span x-show="waStatus === 'disconnected'" class="text-[9px] uppercase font-bold px-1.5 py-0.5 rounded-full bg-red-50 text-red-600 flex items-center gap-1 border border-red-200 shadow-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>Desconectado
                                            </span>
                                            <button type="button" title="Desconectar" x-show="waStatus === 'connected' && wa_provider !== 'meta'" x-on:click="disconnectWa()" class="w-6 h-6 rounded-full bg-red-50 hover:bg-red-100 text-red-600 transition border border-red-200 flex items-center justify-center cursor-pointer shadow-sm shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5.636 5.636a9 9 0 1012.728 0M12 3v9" /></svg>
                                            </button>
                                        </div>
                                        <div class="flex items-center gap-1.5 flex-wrap" x-show="wa_provider === 'meta'" x-cloak>
                                            <template x-if="(!wa_instance || !wa_token) && !wa_waba_id">
                                                <button type="button" @click="startMetaConnect()" :disabled="metaConnecting" title="Conectar com WhatsApp" class="dark-btn-fix bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 px-2 py-1 rounded-md transition text-[11px] font-semibold flex items-center gap-1 shadow-sm">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884M20.52 3.449C18.24 1.245 15.24 0 12.045 0 5.463 0 .104 5.36.101 11.943c0 2.104.549 4.157 1.595 5.965L0 24l6.335-1.652a11.882 11.882 0 005.71 1.447h.005c6.582 0 11.94-5.36 11.943-11.943a11.86 11.86 0 00-3.473-8.403" /></svg>
                                                    <span x-text="metaConnecting ? 'Conectando...' : 'Conectar'"></span>
                                                </button>
                                            </template>
                                            <template x-if="!wa_instance && wa_waba_id">
                                                <button type="button" @click="openMetaAddNumberStep()" title="Cadastrar Número de WhatsApp" class="dark-btn-fix bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 px-2 py-1 rounded-md transition text-[11px] font-semibold flex items-center gap-1 shadow-sm">
                                                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" /></svg>
                                                    Cadastrar Nº
                                                </button>
                                            </template>
                                            <button type="button" @click="metaConfigEditing = true" title="Editar configuração da Meta" class="dark-btn-fix bg-slate-100 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 border border-slate-200 hover:border-indigo-200 px-2 py-1 rounded-md transition text-[11px] font-medium flex items-center gap-1 shadow-sm">
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.27 1.06-.12 1.451l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.27-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.149-.894z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                                Configurações
                                            </button>
                                            <button type="button" @click="metaManualOpen = true" title="Conectar manualmente (número de teste)" class="dark-btn-fix bg-slate-100 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 border border-slate-200 hover:border-indigo-200 px-2 py-1 rounded-md transition text-[11px] font-medium flex items-center gap-1 shadow-sm">
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.042 21.672L13.684 16.6m0 0l-2.51 2.225.569-9.47 5.227 7.917-3.286-.672zM12 2.25V4.5m5.834.166l-1.591 1.591M20.25 10.5H18M7.757 14.743l-1.59 1.59M6 10.5H3.75m4.007-4.243l-1.59-1.59" /></svg>
                                                Conectar
                                            </button>
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <label class="text-[11px] font-semibold text-gray-700 w-32 shrink-0">Plataforma</label>
                                        <select form="configForm" name="whatsapp_provider" x-model="wa_provider" x-on:change="checkWaStatusSilent()" class="flex-1 min-w-0 border border-gray-300 rounded-md p-1.5 text-[11px] focus:ring-2 focus:ring-indigo-500">
                                            <option value="">Desativado</option>
                                            <option value="uazapi">UaZapi</option>
                                            <option value="meta">API Oficial (Meta)</option>
                                        </select>
                                    </div>
                                </div>

                                <div x-show="wa_provider !== ''" x-transition class="space-y-3">
                                    <template x-if="wa_provider === 'uazapi'">
                                        <div class="space-y-1.5">
                                            <div class="flex items-center gap-2">
                                                <label class="text-[11px] font-semibold text-gray-700 w-32 shrink-0">URL (UaZapi)</label>
                                                <input form="configForm" type="url" name="whatsapp_url" x-model="wa_url" x-on:change="checkWaStatusSilent()" class="flex-1 min-w-0 border border-gray-300 rounded-md p-1.5 text-[11px]" placeholder="https://api.uazapi.dev">
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <label class="text-[11px] font-semibold text-gray-700 w-32 shrink-0">Nome da Instância</label>
                                                <input form="configForm" type="text" name="whatsapp_instance" x-model="wa_instance" x-on:change="checkWaStatusSilent()" class="flex-1 min-w-0 border border-gray-300 rounded-md p-1.5 text-[11px]" placeholder="Ex: suporte">
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <label class="text-[11px] font-semibold text-gray-700 w-32 shrink-0">Instance Token</label>
                                                <input form="configForm" type="password" name="whatsapp_token" x-model="wa_token" x-on:change="checkWaStatusSilent()" class="flex-1 min-w-0 border border-gray-300 rounded-md p-1.5 text-[11px]" placeholder="Ex: T0K3N...">
                                            </div>
                                        </div>
                                    </template>
                                    <template x-if="wa_provider === 'meta'">
                                        <div>
                                            <!-- Phone Number ID/token/WABA ID da Meta NÃO vão pelo configForm/Salvar geral -
                                                 connectMeta() já grava isso direto no banco; reenviar por aqui sobrescreveria
                                                 o token de verdade com o estado local (que nunca tem o token real). As acoes
                                                 de conexao/config/manual ficam nos 3 botoes do cabecalho fixo acima - aqui so
                                                 sobra o status informativo, pra nao esticar o modal. -->
                                            <template x-if="!wa_instance && wa_waba_id">
                                                <div class="bg-amber-50 border border-amber-200 rounded-lg p-3 text-[11px] text-amber-700">
                                                    <p class="font-bold mb-0.5">⚠️ Conta da Meta conectada, falta o número</p>
                                                    <p>O WABA já está vinculado - clique em "Cadastrar Nº" acima pra concluir.</p>
                                                </div>
                                            </template>
                                            <template x-if="wa_instance && wa_token">
                                                <div class="bg-emerald-50 border border-emerald-200 rounded-lg p-3 text-[11px] text-emerald-700">
                                                    <p class="font-bold mb-0.5">✅ Conectado via Meta</p>
                                                    <p>Phone Number ID: <span class="font-mono" x-text="wa_instance"></span></p>
                                                    <p>WABA ID: <span class="font-mono" x-text="wa_waba_id || '—'"></span></p>
                                                    <button type="button" @click="checkMetaPhoneStatusLive()" :disabled="metaStatusChecking" class="text-[11px] text-emerald-800 underline hover:no-underline mt-1">
                                                        <span x-text="metaStatusChecking ? 'Consultando...' : 'Verificar status na Meta'"></span>
                                                    </button>
                                                    <div x-show="metaStatusResult" class="mt-2 pt-2 border-t border-emerald-200 space-y-0.5 font-mono text-[10px]">
                                                        <p>status: <span x-text="metaStatusResult?.status ?? '—'"></span></p>
                                                        <p>name_status: <span x-text="metaStatusResult?.name_status ?? '—'"></span></p>
                                                        <p>code_verification_status: <span x-text="metaStatusResult?.code_verification_status ?? '—'"></span></p>
                                                        <p>quality_rating: <span x-text="metaStatusResult?.quality_rating ?? '—'"></span></p>
                                                    </div>
                                                </div>
                                            </template>
                                            <p class="text-[10px] text-gray-400 leading-tight" x-show="!wa_instance">Use "Conectar" acima pra abrir o login oficial da Meta e escolher/criar o Portfólio de Negócios - inclusive o número que já usa no WhatsApp Business do celular, sem perder o histórico.</p>
                                        </div>
                                    </template>
                                </div>

                                <div x-show="wa_provider === 'uazapi'" x-transition class="border-t border-gray-100 pt-3 mt-3">
                                    <button type="button" x-on:click="startWaConnection()" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 rounded-lg text-xs transition flex items-center justify-center gap-1.5 shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c0 .621.504 1.125 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c0 .621.504 1.125 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c0 .621.504 1.125 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z" /></svg>
                                        Conectar / QR Code
                                    </button>
                                </div>
                            </div>
                            <div class="flex justify-end p-4 border-t border-gray-100 shrink-0">
                                <button type="button" @click="saveConfig()" :disabled="saving" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition text-sm flex items-center gap-2">
                                    <svg x-show="!saving" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                    <span x-show="saving" class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                                    <span x-text="saving ? 'Salvando...' : 'Salvar'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL META: CONFIGURAÇÃO DO APP -->
                    <div x-show="metaConfigEditing" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                        <div @click.away="if (metaAppId && metaConfigId && metaAppSecretSet) metaConfigEditing = false" class="bg-white rounded-xl shadow-2xl max-w-md w-full max-h-[85vh] flex flex-col relative border border-slate-200">
                            <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                                <h3 class="text-base font-bold text-gray-800">Configuração do App Meta</h3>
                                <button type="button" x-show="metaAppId && metaConfigId && metaAppSecretSet" @click.stop="metaConfigEditing = false" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                            <div class="flex-1 min-h-0 overflow-y-auto p-5 space-y-2">
                                <p class="text-[11px] font-bold text-gray-600">Credenciais do App Tech Provider (Meta)</p>
                                <p class="text-[10px] text-gray-400 leading-tight">Valem pra todos os assistentes conectados via Meta - só precisa configurar uma vez.</p>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-700 mb-0.5">App ID</label>
                                        <input type="text" x-model="metaConfigForm.meta_app_id" class="w-full border border-gray-300 rounded-md p-1.5 text-[11px]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-700 mb-0.5 flex items-center gap-1">
                                            App Secret
                                            <span x-show="metaAppSecretSet" class="text-emerald-600 font-normal text-[10px]">(já configurado)</span>
                                        </label>
                                        <input type="password" x-model="metaConfigForm.meta_app_secret" :placeholder="metaAppSecretSet ? 'Deixe em branco pra manter o atual' : 'Cole o App Secret aqui'" class="w-full border border-gray-300 rounded-md p-1.5 text-[11px]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-700 mb-0.5">Configuration ID (Embedded Signup)</label>
                                        <input type="text" x-model="metaConfigForm.meta_config_id" class="w-full border border-gray-300 rounded-md p-1.5 text-[11px]">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-700 mb-0.5">Verify Token do Webhook</label>
                                        <input type="text" x-model="metaConfigForm.meta_webhook_verify_token" class="w-full border border-gray-300 rounded-md p-1.5 text-[11px]">
                                    </div>
                                </div>
                                <p class="text-[10px] text-gray-400 leading-tight">Esse Verify Token precisa ser o mesmo configurado no painel da Meta pra URL <code class="text-[10px]">/webhook/whatsapp-meta</code>.</p>
                                <p x-show="metaConfigError" x-text="metaConfigError" class="text-[11px] text-red-600"></p>
                            </div>
                            <div class="flex items-center gap-2 p-5 border-t border-gray-100 shrink-0">
                                <button type="button" @click="saveMetaConfig()" :disabled="metaConfigSaving" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 rounded-lg text-xs transition">
                                    <span x-text="metaConfigSaving ? 'Salvando...' : 'Salvar Configuração da Meta'"></span>
                                </button>
                                <button type="button" x-show="metaAppId && metaConfigId && metaAppSecretSet" @click.stop="metaConfigEditing = false" class="text-[11px] text-gray-500 hover:text-gray-700 px-2">Cancelar</button>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL META: CONECTAR MANUALMENTE -->
                    <div x-show="metaManualOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                        <div @click.away="metaManualOpen = false" class="bg-white rounded-xl shadow-2xl max-w-sm w-full max-h-[85vh] flex flex-col relative border border-slate-200">
                            <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                                <h3 class="text-base font-bold text-gray-800">Conectar manualmente</h3>
                                <button type="button" @click.stop="metaManualOpen = false" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                            <div class="flex-1 min-h-0 overflow-y-auto p-5 space-y-2">
                                <p class="text-[10px] text-gray-400 leading-tight">Pensado pro número de teste gratuito da Meta (tela "Etapa 1. Experimente" do App Review) - cola o Phone Number ID e o Access Token temporário de lá.</p>
                                <div class="flex items-center gap-2">
                                    <label class="text-[11px] font-semibold text-gray-700 w-28 shrink-0">Phone Number ID</label>
                                    <input type="text" x-model="metaManualPhoneNumberId" class="flex-1 min-w-0 border border-gray-300 rounded-md p-1.5 text-[11px] font-mono">
                                </div>
                                <div class="flex items-center gap-2">
                                    <label class="text-[11px] font-semibold text-gray-700 w-28 shrink-0">WABA ID</label>
                                    <input type="text" x-model="metaManualWabaId" placeholder="opcional" class="flex-1 min-w-0 border border-gray-300 rounded-md p-1.5 text-[11px] font-mono">
                                </div>
                                <div class="flex items-center gap-2">
                                    <label class="text-[11px] font-semibold text-gray-700 w-28 shrink-0">Access Token</label>
                                    <input type="text" x-model="metaManualAccessToken" class="flex-1 min-w-0 border border-gray-300 rounded-md p-1.5 text-[11px] font-mono">
                                </div>
                                <p x-show="metaManualError" x-text="metaManualError" class="text-[11px] text-red-600"></p>
                            </div>
                            <div class="p-5 border-t border-gray-100 shrink-0">
                                <button type="button" @click="connectMetaManualSubmit()" :disabled="metaManualSaving" class="w-full bg-gray-700 hover:bg-gray-800 text-white font-bold py-2 rounded-lg text-xs transition">
                                    <span x-text="metaManualSaving ? 'Conectando...' : 'Conectar manualmente'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL META: CADASTRAR NÚMERO (passo 1 do cadastro manual, fora do popup) -->
                    <div x-show="metaPhoneStep === 'add_number'" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                        <div @click.away="metaPhoneStep = null; metaPhoneError = null" class="bg-white rounded-xl shadow-2xl max-w-sm w-full flex flex-col relative border border-slate-200">
                            <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                                <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" /></svg>
                                    Cadastrar Número
                                </h3>
                                <button type="button" @click.stop="metaPhoneStep = null; metaPhoneError = null" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                            <div class="p-5 space-y-3">
                                <p x-show="metaLoadingNumbers" class="text-[11px] text-gray-400">Verificando números já existentes nessa conta...</p>
                                <template x-if="!metaLoadingNumbers && metaExistingNumbers.length > 0">
                                    <div class="space-y-1.5">
                                        <p class="text-[11px] font-bold text-gray-600">Já existe(m) número(s) nessa conta - continuar um deles?</p>
                                        <template x-for="number in metaExistingNumbers" :key="number.id">
                                            <button type="button" @click="useExistingMetaNumber(number)" class="w-full text-left bg-amber-50 hover:bg-amber-100 border border-amber-200 rounded-lg p-2.5 text-[11px] transition">
                                                <span class="font-bold text-gray-700" x-text="number.display_phone_number || number.id"></span>
                                                <span class="text-gray-500" x-text="' - ' + (number.code_verification_status || 'pendente')"></span>
                                            </button>
                                        </template>
                                        <p class="text-[11px] text-gray-400 pt-1">Ou cadastre um número novo abaixo:</p>
                                    </div>
                                </template>
                                <div class="grid grid-cols-3 gap-2">
                                    <div>
                                        <label class="block text-[11px] font-semibold text-gray-700 mb-0.5">DDI</label>
                                        <input type="text" x-model="metaNewPhoneCc" placeholder="55" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs">
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-[11px] font-semibold text-gray-700 mb-0.5">Número (DDD + número)</label>
                                        <input type="text" x-model="metaNewPhoneNumber" placeholder="11999998888" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-gray-700 mb-0.5">Nome de Exibição</label>
                                    <input type="text" x-model="metaVerifiedName" placeholder="Ex: InHouse Suporte" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs">
                                    <p class="text-[10px] text-gray-400 mt-1 leading-tight">É o nome que aparece pro cliente no WhatsApp. A Meta pode levar um tempo pra aprovar, mas o número já funciona antes disso.</p>
                                </div>
                                <p x-show="metaPhoneError" x-text="metaPhoneError" class="text-[11px] text-red-600"></p>
                            </div>
                            <div class="flex justify-end p-4 border-t border-gray-100 shrink-0">
                                <button type="button" @click="submitMetaPhoneNumber()" :disabled="metaPhoneSaving" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition text-sm">
                                    <span x-text="metaPhoneSaving ? 'Cadastrando...' : 'Avançar'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL META: SMS OU LIGAÇÃO (passo 2) -->
                    <div x-show="metaPhoneStep === 'choose_method'" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                        <div @click.away="metaPhoneStep = null; metaPhoneError = null" class="bg-white rounded-xl shadow-2xl max-w-sm w-full flex flex-col relative border border-slate-200">
                            <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                                <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.288 15.038a5.25 5.25 0 017.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12.53 18.22l-.53.53-.53-.53a.75.75 0 011.06 0z" /></svg>
                                    Como quer receber o código?
                                </h3>
                                <button type="button" @click.stop="metaPhoneStep = null; metaPhoneError = null" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                            <div class="p-5">
                                <p class="text-xs text-gray-500 mb-3">Sem pressa - escolha com calma. Números fixos e 0800 só recebem por ligação.</p>
                                <div class="grid grid-cols-2 gap-3">
                                    <button type="button" @click="chooseMetaCodeMethod('sms')" :disabled="metaPhoneSaving" class="flex flex-col items-center gap-2 p-4 rounded-xl border-2 border-gray-200 hover:border-indigo-400 hover:bg-indigo-50 transition text-center">
                                        <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 006 3.75v16.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 20.25V3.75a2.25 2.25 0 00-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" /></svg>
                                        </span>
                                        <span class="text-xs font-bold text-gray-700">SMS</span>
                                    </button>
                                    <button type="button" @click="chooseMetaCodeMethod('voice')" :disabled="metaPhoneSaving" class="flex flex-col items-center gap-2 p-4 rounded-xl border-2 border-gray-200 hover:border-indigo-400 hover:bg-indigo-50 transition text-center">
                                        <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                                        </span>
                                        <span class="text-xs font-bold text-gray-700">Ligação</span>
                                    </button>
                                </div>
                                <p x-show="metaPhoneError" x-text="metaPhoneError" class="text-[11px] text-red-600 mt-3"></p>
                                <p x-show="metaPhoneSaving" class="text-[11px] text-gray-400 mt-3">Enviando...</p>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL META: DIGITAR O CÓDIGO (passo 3, já registra o número no final) -->
                    <div x-show="metaPhoneStep === 'enter_code'" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                        <div @click.away="metaPhoneStep = null; metaPhoneError = null" class="bg-white rounded-xl shadow-2xl max-w-sm w-full flex flex-col relative border border-slate-200">
                            <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                                <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    Digite o Código
                                </h3>
                                <button type="button" @click.stop="metaPhoneStep = null; metaPhoneError = null" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                            <div class="p-5 space-y-2">
                                <p class="text-xs text-gray-500" x-text="metaCodeMethod === 'voice' ? 'Atenda a ligação e digite o código informado.' : 'Digite o código recebido por SMS.'"></p>
                                <input type="text" x-model="metaVerificationCode" maxlength="8" placeholder="000000" class="w-full border border-gray-300 rounded-lg p-2.5 text-center text-lg font-mono tracking-widest" @keydown.enter="submitMetaVerificationCode()">
                                <p x-show="metaPhoneError" x-text="metaPhoneError" class="text-[11px] text-red-600"></p>
                                <button type="button" @click="metaPhoneStep = 'choose_method'; metaPhoneError = null" class="text-[11px] text-indigo-600 hover:text-indigo-800">Não recebi - pedir de novo</button>
                            </div>
                            <div class="flex justify-end p-4 border-t border-gray-100 shrink-0">
                                <button type="button" @click="submitMetaVerificationCode()" :disabled="metaPhoneSaving" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition text-sm">
                                    <span x-text="metaPhoneSaving ? 'Confirmando...' : 'Confirmar'"></span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL DE CAMPOS DE QUALIFICAÇÃO / LEAD -->
                    <div x-show="showLeadModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4" x-transition>
                        <div x-on:click.away="showLeadModal = false" class="bg-white rounded-xl shadow-2xl max-w-3xl w-full flex flex-col relative border border-slate-200 max-h-[85vh]">
                            
                            <div class="flex justify-between items-center border-b border-slate-100 p-5 shrink-0">
                                <div class="flex items-center gap-3">
                                    <span class="p-2.5 bg-indigo-50 text-indigo-600 rounded-lg">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM3.75 12h.007v.008H3.75V12zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm-.375 5.25h.007v.008H3.75v-.008zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z" /></svg>
                                    </span>
                                    <div>
                                        <h3 class="text-base font-bold text-slate-800">Campos de Qualificação (Variáveis)</h3>
                                        <p class="text-xs text-slate-500 font-medium mt-0.5">Defina os dados que a IA deve capturar para abrir chamados (InSoft Omni).</p>
                                    </div>
                                </div>
                                <button type="button" x-on:click.stop="showLeadModal = false" class="text-slate-400 hover:text-slate-600 p-2 rounded-lg hover:bg-slate-100 transition">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>

                            <div class="p-5 overflow-y-auto bg-slate-50 flex-1">
                                <div class="space-y-3">
                                    <template x-for="(field, index) in leadFields" :key="index">
                                        <div class="bg-white p-3.5 rounded-lg border border-slate-200 shadow-sm flex items-start gap-3 relative group">
                                            <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-[10px] uppercase tracking-wide font-bold text-slate-500 mb-1">Nome de Exibição (Label)</label>
                                                    <input type="text" x-model="field.label" :name="'lead_fields['+index+'][label]'" placeholder="Ex: Nome Completo" class="w-full border border-slate-200 rounded-md px-3 py-2 text-xs focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                                                </div>
                                                <div>
                                                    <label class="block text-[10px] uppercase tracking-wide font-bold text-slate-500 mb-1">Variável Interna (InSoft Omni)</label>
                                                    <input type="text" x-model="field.name" :name="'lead_fields['+index+'][name]'" placeholder="Ex: client_name" class="w-full border border-slate-200 bg-slate-50 rounded-md px-3 py-2 text-xs font-mono focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none">
                                                </div>
                                            </div>
                                            <button type="button" @click="leadFields.splice(index, 1)" class="mt-5 p-2 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded-md transition" title="Remover Campo">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                            </button>
                                        </div>
                                    </template>

                                    <div x-show="leadFields.length === 0" class="text-center py-8 border-2 border-dashed border-slate-200 rounded-xl bg-white">
                                        <svg class="w-8 h-8 text-slate-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                                        <p class="text-xs text-slate-500 font-medium">Nenhum campo dinâmico cadastrado.</p>
                                    </div>
                                </div>
                                
                                <button type="button" @click="leadFields.push({label: '', name: ''})" class="mt-4 w-full border-2 border-dashed border-indigo-200 text-indigo-600 hover:bg-indigo-50 hover:border-indigo-300 font-semibold py-3 rounded-xl text-xs transition flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                    Adicionar Novo Campo
                                </button>
                            </div>

                            <div class="flex justify-between items-center p-5 border-t border-slate-100 bg-white rounded-b-xl shrink-0">
                                <p class="text-[10px] text-slate-400 font-medium w-2/3 leading-tight">Dica: O campo "Variável Interna" deve ser o mesmo nome esperado pela API do InSoft Omni (sem espaços, ex: cpf_cliente).</p>
                                <button type="button" x-on:click.stop="showLeadModal = false" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-6 py-2.5 rounded-lg text-xs transition shadow-sm">
                                    Concluído
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL DIAGNÓSTICO DO WEBHOOK -->
                    <div x-show="showWebhookModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4" x-transition>
                        <div x-on:click.away="closeWebhookModal()" class="bg-white rounded-xl shadow-2xl max-w-2xl w-full p-6 relative border border-slate-200 space-y-5">
                            
                            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                                <div class="flex items-center gap-2">
                                    <span class="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 011.45.12l.773.774c.39.389.44 1.002.12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.56.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738c.32.447.27 1.06-.12 1.451l-.774.773a1.125 1.125 0 01-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527c-.447.32-1.06.27-1.45-.12l-.773-.774a1.125 1.125 0 01-.12-1.45l.527-.737c.25-.35.273-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 01.12-1.45l.773-.773a1.125 1.125 0 011.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.149-.894z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    </span>
                                    <h3 class="text-sm font-bold text-slate-800">Webhook & Diagnóstico do Sistema</h3>
                                </div>
                                <button type="button" x-on:click.stop="closeWebhookModal()" class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-100 transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">URL do Webhook do Assistente</label>
                                <div class="flex items-center gap-2">
                                    <input type="text" readonly id="modalWebhookUrl" value="{{ request()->schemeAndHttpHost() }}/webhook/whatsapp/{{ $configuring->id }}" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-700 font-mono outline-none">
                                    <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('modalWebhookUrl').value); alertModal('URL copiada!');" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded-lg text-xs transition shrink-0">Copiar</button>
                                </div>
                            </div>

                            <div>
                                <div class="flex items-center justify-between mb-2">
                                    <label class="text-xs font-semibold text-slate-600 flex items-center gap-1.5">
                                        <span>Raio-X da Última Requisição</span>
                                    </label>
                                    <button type="button" onclick="window.location.href='/?configure={{ $configuring->id }}&modal=webhook'" class="text-indigo-600 hover:text-indigo-800 text-xs font-semibold flex items-center gap-1">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                                        Atualizar
                                    </button>
                                </div>

                                <div class="bg-slate-900 text-slate-100 p-4 rounded-xl text-[11px] font-mono border border-slate-800 max-h-72 overflow-y-auto space-y-2">
                                    @if($lastWebhook)
                                        @php
                                            $whDate = \Carbon\Carbon::parse($lastWebhook['timestamp'] ?? now())->setTimezone($assistantTz ?? 'America/Sao_Paulo')->format('d/m/Y H:i:s');
                                        @endphp
                                        <div class="flex justify-between border-b border-slate-800 pb-2 mb-2">
                                            <span class="text-slate-400">Data/Hora: {{ $whDate }}</span>
                                            <span class="text-slate-400">Remetente: <strong class="text-slate-200">{{ $lastWebhook['sender'] ?? '-' }}</strong></span>
                                        </div>
                                        <p><span class="text-slate-400">Mensagem:</span> <span class="text-slate-100 font-sans font-medium">"{{ $lastWebhook['user_message'] ?? '-' }}"</span></p>
                                        
                                        @if(isset($lastWebhook['ai_reply']))
                                            <p class="truncate"><span class="text-slate-400">Resposta IA:</span> <span class="text-emerald-400 font-sans font-medium">{{ $lastWebhook['ai_reply'] }}</span></p>
                                        @endif

                                        <div class="pt-2 border-t border-slate-800 flex items-center justify-between mt-2">
                                            <span class="text-slate-400">Status do Disparo:</span>
                                            @if(($lastWebhook['wa_send_result']['success'] ?? false) === true)
                                                <span class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/20 px-2 py-0.5 rounded text-[10px] font-semibold">ENTREGUE</span>
                                            @else
                                                <span class="bg-rose-500/10 text-rose-400 border border-rose-500/20 px-2 py-0.5 rounded text-[10px] font-semibold">FALHOU</span>
                                            @endif
                                        </div>

                                        @if(isset($lastWebhook['error']))
                                            <div class="bg-rose-950/40 border border-rose-800/40 p-2 rounded text-rose-300 mt-2">
                                                Motivo: {{ $lastWebhook['error'] }}
                                            </div>
                                        @endif

                                        @if(isset($lastWebhook['wa_send_result']['error']))
                                            <div class="bg-rose-950/40 border border-rose-800/40 p-2 rounded text-rose-300 mt-2">
                                                Resposta API: {{ $lastWebhook['wa_send_result']['error'] }}
                                            </div>
                                        @endif

                                        @if(isset($lastWebhook['raw_snippet']))
                                            <div class="mt-3 pt-2 border-t border-slate-800 text-[10px]">
                                                <span class="text-slate-500 block mb-1">Payload Recebido:</span>
                                                <div class="bg-slate-950 p-2 rounded text-slate-400 font-mono break-all text-[9px]">
                                                    {{ $lastWebhook['raw_snippet'] }}
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        <p class="text-slate-500 italic py-4 text-center font-sans">Nenhum evento registrado. Mande uma mensagem para gerar o diagnóstico.</p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex justify-end pt-2 border-t border-slate-100">
                                <button type="button" x-on:click.stop="closeWebhookModal()" class="dark-btn-fix-neutral bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-4 py-2 rounded-lg text-xs transition">
                                    Fechar
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- MODAL DO QR CODE -->
                    <div x-show="showWaModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 backdrop-blur-sm p-4" x-transition>
                        <div x-on:click.away="showWaModal = false" class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 text-center relative border border-gray-100">
                            
                            <button type="button" x-on:click.stop="showWaModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition p-1 rounded-lg">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>

                            <h3 class="text-lg font-bold text-gray-800 mb-1 flex items-center justify-center gap-2">
                                <svg class="w-5 h-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" /></svg>
                                Conexão WhatsApp
                            </h3>
                            <p class="text-xs text-gray-500 mb-6">{{ $configuring->name }}</p>

                            <div x-show="waLoading && !waResult" class="py-8 space-y-3">
                                <div class="inline-block animate-spin rounded-full h-10 w-10 border-4 border-emerald-500 border-t-transparent"></div>
                                <p class="text-sm font-semibold text-gray-600">Acessando API...</p>
                            </div>

                            <div x-show="waResult !== null">
                                <template x-if="waResult?.connected">
                                    <div class="py-6 space-y-3">
                                        <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto">
                                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                        </div>
                                        <h4 class="text-base font-bold text-gray-800">WhatsApp Conectado!</h4>
                                        <p class="text-xs text-gray-500" x-text="waResult?.message"></p>
                                    </div>
                                </template>

                                <template x-if="waResult?.qr && !waResult?.connected">
                                    <div class="space-y-4">
                                        <p class="text-xs text-gray-600 font-medium" x-text="waResult?.message"></p>
                                        <div class="bg-gray-50 p-4 rounded-xl inline-block border border-gray-200 shadow-inner">
                                            <img :src="waResult.qr" alt="QR Code" class="w-56 h-56 object-contain mx-auto rounded-lg">
                                        </div>
                                        <p class="text-[11px] text-gray-400">1. Abra o WhatsApp no celular<br>2. Toque em <b>Aparelhos Conectados</b> > <b>Conectar um Aparelho</b></p>
                                        
                                        <div class="text-[10px] text-gray-400 mt-2 flex items-center justify-center gap-1.5 bg-gray-50 py-1.5 rounded border border-gray-100">
                                            <span class="inline-block animate-spin rounded-full h-3 w-3 border-2 border-emerald-500 border-t-transparent"></span>
                                            Aguardando leitura... (Tentativa <span x-text="pollAttempts"></span>/20)
                                        </div>
                                    </div>
                                </template>

                                <template x-if="!waResult?.qr && !waResult?.connected && waResult?.success">
                                    <div class="py-6 space-y-3">
                                        <div class="inline-block animate-spin rounded-full h-8 w-8 border-3 border-emerald-500 border-t-transparent"></div>
                                        <p class="text-xs text-gray-600 font-semibold">Instância acordou! Obtendo imagem do QR Code...</p>
                                        <p class="text-[11px] text-gray-400" x-text="`Tentativa ${pollAttempts} de 20 (Aguarde 3s...)`"></p>
                                    </div>
                                </template>

                                <template x-if="!waResult?.success">
                                    <div class="py-4 space-y-2">
                                        <div class="w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" /></svg>
                                        </div>
                                        <p class="text-xs font-semibold text-red-600" x-text="waResult?.message"></p>
                                    </div>
                                </template>
                            </div>

                            <div class="mt-6 pt-4 border-t border-gray-100 flex gap-2">
                                <button type="button" x-on:click="runWaPoll()" :disabled="waLoading" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 rounded-lg text-xs transition">
                                    Atualizar / Tentar Novamente
                                </button>
                                <button type="button" x-on:click.stop="showWaModal = false" class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2 rounded-lg text-xs transition">
                                    Fechar
                                </button>
                            </div>

                        </div>
                    </div>

                </form>
                </div>

                <!-- MODAL EDITAR ASSISTENTE (NOME E EMPRESA) -->
                <div x-show="renameModalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                    <div @click.away="renameModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-sm w-full p-6 relative border border-slate-200">
                        <h3 class="text-base font-bold text-gray-800 mb-4">Editar Assistente</h3>
                        <div x-show="renameError" x-cloak class="bg-red-50 border border-red-200 text-red-700 text-xs px-3 py-2 rounded-lg mb-3" x-text="renameError"></div>
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Nome</label>
                        <input type="text" x-model="renameValue" @keydown.enter="saveRename()" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm mb-4 outline-none focus:border-indigo-500">
                        <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Nome da Empresa (opcional)</label>
                        <input type="text" x-model="companyValue" @keydown.enter="saveRename()" placeholder="Ex: InHouse" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm mb-5 outline-none focus:border-indigo-500">
                        <div class="flex justify-end gap-2">
                            <button type="button" @click="renameModalOpen = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition">Cancelar</button>
                            <button type="button" @click="saveRename()" :disabled="renameSaving" :class="renameSaving ? 'opacity-50 cursor-not-allowed' : ''" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg transition">
                                <span x-text="renameSaving ? 'Salvando...' : 'Salvar'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- MODAL VER BASE DE CONHECIMENTO (unica forma de consultar/gerenciar a base agora - grid ordenavel, exclusao individual/lote, export CSV) -->
                <div x-show="kbModalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                    <div @click.away="if (!$store.confirmDialog.visible && !$store.alertDialog.visible) kbModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-6xl w-full max-h-[88vh] flex flex-col relative border border-slate-200">
                        <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-indigo-500"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 9.776c.112-.017.227-.026.344-.026h15.812c.117 0 .232.009.344.026m-16.5 0a2.25 2.25 0 00-1.883 2.542l.857 6a2.25 2.25 0 002.227 1.932H19.05a2.25 2.25 0 002.227-1.932l.857-6a2.25 2.25 0 00-1.883-2.542m-16.5 0V6A2.25 2.25 0 016 3.75h3.879a1.5 1.5 0 011.06.44l2.122 2.12a1.5 1.5 0 001.06.44H18A2.25 2.25 0 0120.25 9v.776" /></svg>
                                Base de Conhecimento — {{ $configuring->name ?? '' }}
                            </h3>
                            <div class="flex items-center gap-4">
                                <a href="/?action=export_knowledge_base&assistant_id={{ $configuring->id ?? '' }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg>
                                    Exportar CSV
                                </a>
                                <button type="button" @click="kbModalOpen = false; persistOpenModal('kb', false); window.location.reload()" class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                            </div>
                        </div>

                        <div class="px-5 pt-4 shrink-0 border-b border-gray-100 pb-4">
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="bg-slate-50 p-3 rounded-lg border border-slate-200">
                                    <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1">Anexar Arquivos (PDF, Word, TXT)</label>
                                    <div class="flex items-stretch gap-2">
                                        <button type="button" @click="$refs.docsInput.click()" title="Escolher arquivos" class="p-2.5 border border-gray-300 rounded-lg text-gray-500 hover:text-indigo-600 hover:border-indigo-300 bg-white transition shrink-0">
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" /></svg>
                                        </button>
                                        <input type="file" x-ref="docsInput" multiple accept=".pdf,.doc,.docx,.txt" class="hidden" @change="docsCount = $event.target.files.length">
                                        <span class="flex-1 min-w-0 flex items-center text-sm text-gray-500 border border-gray-200 rounded-lg px-3 bg-white truncate" x-text="docsCount + (docsCount === 1 ? ' arquivo' : ' arquivos')"></span>
                                        <button type="button" @click="uploadDocs()" :disabled="docsUploading" title="Anexar arquivos selecionados" class="bg-indigo-600 hover:bg-indigo-700 text-white p-2.5 rounded-lg flex items-center justify-center shrink-0 transition shadow-sm">
                                            <svg x-show="!docsUploading" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                                            <span x-show="docsUploading" class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                                        </button>
                                    </div>
                                </div>

                                <div class="bg-slate-50 p-3 rounded-lg border border-slate-200">
                                    <label class="flex items-center gap-1 text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1">
                                        🌐 Importar Site (Extração de Conteúdo)
                                        <span title="O sistema irá varrer a URL, identificar as páginas internas e extrair o texto útil automaticamente." class="cursor-help shrink-0">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                                        </span>
                                    </label>
                                    <div class="flex items-stretch gap-2">
                                        <input type="url" x-model="websiteToCrawl" placeholder="https://www.site.com" class="block w-full min-w-0 text-sm border border-slate-300 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-indigo-500">

                                        <button type="button" @click="startCrawler()" :disabled="crawling" :class="crawling ? 'bg-indigo-400 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700'" title="Extrair conteúdo do site" class="text-white p-2.5 rounded-lg flex items-center justify-center shrink-0 transition shadow-sm">
                                            <svg x-show="!crawling" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l3 3m-3-3l-3 3M6.75 19.5a4.5 4.5 0 01-1.41-8.775 5.25 5.25 0 0110.233-2.33 3 3 0 013.758 3.848A3.752 3.752 0 0118 19.5H6.75z" /></svg>
                                            <span x-show="crawling" class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                                        </button>
                                    </div>

                                    <div x-show="crawling" class="mt-3" x-cloak>
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-[10px] font-bold text-indigo-600 truncate max-w-[85%]" x-text="crawlProgressText"></span>
                                            <span class="text-[10px] font-bold text-slate-500" x-text="crawlPercent + '%'"></span>
                                        </div>
                                        <div class="w-full bg-slate-200 rounded-full h-1.5 overflow-hidden">
                                            <div class="bg-indigo-600 h-1.5 rounded-full transition-all duration-300" :style="'width: ' + crawlPercent + '%'"></div>
                                        </div>
                                    </div>

                                </div>

                                <div class="bg-slate-50 p-3 rounded-lg border border-slate-200">
                                    <label class="flex items-center gap-1 text-[11px] font-bold text-slate-500 uppercase tracking-wide mb-1">
                                        🗂️ Varrer Site (Estrutura de Menu)
                                        <span title="Entende a estrutura de menu do site (home, itens e submenus) e salva cada página como um documento organizado nessa mesma hierarquia." class="cursor-help shrink-0">
                                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" /></svg>
                                        </span>
                                    </label>
                                    <div class="flex items-stretch gap-2">
                                        <input type="url" x-model="siteMenuUrl" placeholder="https://www.site.com" class="block w-full min-w-0 text-sm border border-slate-300 rounded-lg px-3 py-2 outline-none focus:ring-2 focus:ring-indigo-500">

                                        <button type="button" @click="startMenuCrawler()" :disabled="menuCrawling" :class="menuCrawling ? 'bg-indigo-400 cursor-not-allowed' : 'bg-indigo-600 hover:bg-indigo-700'" title="Varrer estrutura de menu do site" class="text-white p-2.5 rounded-lg flex items-center justify-center shrink-0 transition shadow-sm">
                                            <svg x-show="!menuCrawling" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="19" y1="5" x2="10" y2="14" />
                                                <path d="M10 14l-6 2 1.5 5 6-2z" />
                                                <line x1="6" y1="20" x2="4.5" y2="22.5" />
                                                <line x1="8" y1="19.5" x2="7" y2="22.5" />
                                                <line x1="10" y1="19" x2="9.5" y2="22" />
                                            </svg>
                                            <span x-show="menuCrawling" class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                                        </button>
                                    </div>

                                    <div x-show="menuCrawling" x-cloak x-ref="menuCrawlLogBox" class="mt-3 max-h-32 overflow-y-auto custom-scroll bg-white border border-slate-200 rounded-lg p-2 space-y-1">
                                        <template x-for="(item, i) in menuCrawlLog" :key="i">
                                            <div class="text-[10px] flex items-center gap-1.5">
                                                <span x-show="item.status === 'pending'" class="inline-block animate-spin rounded-full h-2.5 w-2.5 border-2 border-indigo-400 border-t-transparent shrink-0"></span>
                                                <span x-show="item.status === 'ok'" class="text-emerald-500 shrink-0">✓</span>
                                                <span x-show="item.status === 'fail'" class="text-red-500 shrink-0">✗</span>
                                                <span x-show="item.status === 'done'" class="text-indigo-500 shrink-0">✓</span>
                                                <span class="truncate text-slate-600" x-text="item.label"></span>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between px-5 py-3 shrink-0 bg-white border-b border-gray-100 relative z-20">
                            <label class="flex items-center gap-1.5 text-[11px] text-slate-600 cursor-pointer hover:text-indigo-600 transition">
                                <input type="checkbox" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer" :checked="allSelected" @click="toggleAll()">
                                <span class="font-bold">Selecionar Todos</span>
                            </label>
                            <button type="button" x-show="selectedFiles.length > 0" x-transition @click="submitBulkDelete()" class="text-[11px] bg-red-50 hover:bg-red-100 text-red-600 border border-red-200 px-2.5 py-1.5 rounded-lg font-bold flex items-center gap-1 transition shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                Apagar (<span x-text="selectedFiles.length"></span>)
                            </button>
                        </div>

                        <div class="flex-1 min-h-0 overflow-auto px-5 pb-5">
                            <table class="w-full text-sm text-left">
                                <thead>
                                    <tr class="border-b border-gray-200 text-gray-500 uppercase text-[11px] tracking-wide">
                                        <th class="sticky top-0 z-10 bg-white py-2.5 pr-3 w-8"></th>
                                        <template x-for="col in [{ key: 'name', label: 'Nome' }, { key: 'type', label: 'Tipo' }, { key: 'size', label: 'Tamanho' }, { key: 'crawled_at', label: 'Data/Hora' }]" :key="col.key">
                                            <th class="sticky top-0 z-10 bg-white py-2.5 pr-3 cursor-pointer select-none hover:text-indigo-600 transition" @click="toggleKbSort(col.key)">
                                                <span x-text="col.label"></span>
                                                <span x-show="kbSortField === col.key" x-text="kbSortDir === 'asc' ? '▲' : '▼'" class="ml-0.5"></span>
                                            </th>
                                        </template>
                                        <th class="sticky top-0 z-10 bg-white py-2.5 pr-3 w-8"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="row in kbSortedRows()" :key="row.index">
                                        <tr class="border-b border-gray-100 hover:bg-gray-50">
                                            <td class="py-2.5 pr-3">
                                                <input type="checkbox" :value="String(row.index)" x-model="selectedFiles" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                                            </td>
                                            <td class="py-2.5 pr-3 font-medium text-gray-800 max-w-[440px] truncate" x-text="row.name"></td>
                                            <td class="py-2.5 pr-3 text-gray-500" x-text="row.type"></td>
                                            <td class="py-2.5 pr-3 text-gray-500" x-text="row.size ? (row.size > 1024 ? Math.round(row.size / 1024) + ' KB' : row.size + ' B') : '—'"></td>
                                            <td class="py-2.5 pr-3 text-gray-500" x-text="row.crawled_at || '—'"></td>
                                            <td class="py-2.5 pr-3">
                                                <button type="button" @click="deleteKbFile(row.index)" class="text-gray-400 hover:text-red-600 hover:bg-red-50 p-1 rounded transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                    <tr x-show="kbLoading">
                                        <td colspan="6" class="py-8 text-center text-gray-400">Carregando...</td>
                                    </tr>
                                    <tr x-show="!kbLoading && kbRows.length === 0">
                                        <td colspan="6" class="py-8 text-center text-gray-400">Nenhum documento na base de conhecimento.</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                </div>

            @else
                <div x-data="{
                    view: localStorage.getItem('assistant_view') || 'card',
                    filter: localStorage.getItem('assistant_filter') || 'active',
                    total: {{ $assistants->count() }},
                    activeCount: {{ $assistants->where('is_active', true)->count() }},
                    inactiveCount: {{ $assistants->filter(fn($a) => !$a->is_active && ($a->status ?? null) !== 'maintenance')->count() }},
                    maintenanceCount: {{ $assistants->where('status', 'maintenance')->count() }},
                    createAssistantModalOpen: false,
                    get currentCount() {
                        if (this.filter === 'active') return this.activeCount;
                        if (this.filter === 'inactive') return this.inactiveCount;
                        if (this.filter === 'maintenance') return this.maintenanceCount;
                        return this.total;
                    }
                }" x-init="
                    $watch('filter', value => localStorage.setItem('assistant_filter', value));
                    $watch('view', value => localStorage.setItem('assistant_view', value));
                " class="flex flex-col h-[calc(100vh-10rem)]">
                <div class="mb-3 shrink-0 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <h1 class="text-xl font-bold text-gray-800">Gestão de Assistentes IA</h1>
                        <p class="text-xs text-gray-500 mt-1">Crie, configure e monitore seus assistentes virtuais multimodais integrados ao WhatsApp e canais de atendimento.</p>
                    </div>
                    <button type="button" @click="createAssistantModalOpen = true" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2 px-4 rounded-lg transition shadow-sm flex items-center gap-1.5 whitespace-nowrap shrink-0">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg> Novo Assistente
                    </button>
                </div>

                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-3 shrink-0">
                    <h2 class="text-base font-bold text-gray-700">Assistentes Cadastrados (<span x-text="currentCount"></span>/<span x-text="total"></span>)</h2>
                    
                    <div class="flex items-center gap-3">
                        <div class="flex items-center bg-gray-200/80 dark:bg-gray-700 p-0.5 rounded-lg border border-gray-200 dark:border-gray-600">
                            <button type="button" @click="view = 'card'" :class="view === 'card' ? 'bg-white dark:bg-indigo-600 text-indigo-600 dark:text-white shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white'" class="px-2.5 py-1 rounded-md text-xs font-bold transition flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z" /></svg>
                                Cards
                            </button>
                            <button type="button" @click="view = 'list'" :class="view === 'list' ? 'bg-white dark:bg-indigo-600 text-indigo-600 dark:text-white shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white'" class="px-2.5 py-1 rounded-md text-xs font-bold transition flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M3.75 4.5h16.5" /></svg>
                                Lista
                            </button>
                        </div>

                        <div class="flex items-center gap-2 bg-white px-3 py-1.5 rounded-lg border border-gray-200 shadow-sm">
                            <label class="text-xs text-gray-500 font-medium">Status:</label>
                            <select x-model="filter" class="text-xs font-bold text-gray-700 bg-transparent focus:outline-none cursor-pointer">
                                <option value="active">🟢 Ativos</option>
                                <option value="inactive">⚪ Inativos</option>
                                <option value="maintenance">🔧 Manutenção</option>
                                <option value="all">Todos</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="border border-gray-200 dark:border-gray-700 rounded-xl bg-gray-50/40 dark:bg-gray-900 p-4 flex-1 min-h-0 overflow-y-auto custom-scroll">
                <div x-show="view === 'card'" x-transition class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @forelse($assistants as $assistant)
                        <div x-show="(filter === 'all') || (filter === 'active' && {{ $assistant->is_active ? 'true' : 'false' }}) || (filter === 'inactive' && {{ (!$assistant->is_active && ($assistant->status ?? null) !== 'maintenance') ? 'true' : 'false' }}) || (filter === 'maintenance' && {{ ($assistant->status ?? null) === 'maintenance' ? 'true' : 'false' }})"
                            class="light-surface bg-white p-3 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition duration-200 flex flex-col justify-between gap-2">

                            <div class="flex justify-between items-start gap-2">
                                <div class="min-w-0">
                                    <h3 class="font-bold text-gray-800 truncate text-lg" title="{{ $assistant->name }}">{{ $assistant->name }}</h3>
                                    @if($assistant->company_name)
                                        <p class="text-[11px] text-gray-400 font-semibold truncate">{{ $assistant->company_name }}</p>
                                    @endif
                                </div>

                                @php
                                    $cardCurrentStatus = $assistant->status ?? ($assistant->is_active ? 'active' : 'inactive');
                                    $cardStatusMeta = [
                                        'active' => ['label' => 'Ativo', 'classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100', 'dot' => 'fill-emerald-500'],
                                        'inactive' => ['label' => 'Inativo', 'classes' => 'bg-gray-100 text-gray-600 border-gray-300 hover:bg-gray-200', 'dot' => 'fill-gray-400'],
                                        'maintenance' => ['label' => 'Manutenção', 'classes' => 'bg-amber-50 text-amber-700 border-amber-200 hover:bg-amber-100', 'dot' => 'fill-amber-500'],
                                    ];
                                @endphp
                                <div x-data="{ statusMenuOpen: false }" class="relative shrink-0">
                                    <button type="button" @click="statusMenuOpen = !statusMenuOpen" class="text-xs px-3 py-1 rounded-full font-semibold transition border flex items-center gap-1.5 shrink-0 {{ $cardStatusMeta[$cardCurrentStatus]['classes'] }}">
                                        <svg class="w-2 h-2 {{ $cardStatusMeta[$cardCurrentStatus]['dot'] }}" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3" /></svg>
                                        {{ $cardStatusMeta[$cardCurrentStatus]['label'] }}
                                    </button>
                                    <div x-show="statusMenuOpen" x-cloak x-transition @click.away="statusMenuOpen = false" class="absolute right-0 mt-1 w-40 bg-white rounded-lg shadow-lg border border-gray-200 z-20 overflow-hidden">
                                        @foreach($cardStatusMeta as $cardStatusKey => $cardMeta)
                                            @if($cardStatusKey !== $cardCurrentStatus)
                                                <form action="/" method="POST">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="assistant_id" value="{{ $assistant->id }}">
                                                    <input type="hidden" name="status" value="{{ $cardStatusKey }}">
                                                    <button type="submit" class="w-full text-left text-xs px-3 py-2 hover:bg-gray-50 transition flex items-center gap-2 text-gray-700">
                                                        <svg class="w-2 h-2 {{ $cardMeta['dot'] }}" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3" /></svg>
                                                        {{ $cardMeta['label'] }}
                                                    </button>
                                                </form>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between border-t border-gray-100 pt-1.5">
                                <div class="flex items-center gap-0.5">
                                    <a href="/?configure={{ $assistant->id }}" title="Configurar" onclick="sessionStorage.removeItem('scrollpos_config_{{ $assistant->id }}'); sessionStorage.removeItem('openmodal_config_{{ $assistant->id }}');" class="text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 p-1.5 rounded-lg transition flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" /></svg>
                                    </a>

                                    <button type="button" title="Testar Chat Público" onclick="openChatPopup({{ $assistant->id }})" class="text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 p-1.5 rounded-lg transition flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.522 1.522 0 011.037-.443 48.282 48.282 0 005.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" /></svg>
                                    </button>

                                    <button type="button" title="Copiar link do chat" onclick="copyChatLink({{ $assistant->id }})" class="text-gray-400 hover:text-indigo-600 hover:bg-gray-100 p-1.5 rounded-lg transition flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 011.927-.184" /></svg>
                                    </button>

                                    <a href="/?conversations_id={{ $assistant->id }}" title="Conversas" class="text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 p-1.5 rounded-lg transition flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.573 16.49 16.638 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                    </a>

                                    <a href="/?view=surveys&assistant_id={{ $assistant->id }}" title="Pesquisas" class="text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 p-1.5 rounded-lg transition flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" /></svg>
                                    </a>

                                    <a href="/?view=agenda&assistant_id={{ $assistant->id }}" title="Agenda" class="text-gray-500 hover:text-indigo-600 hover:bg-indigo-50 p-1.5 rounded-lg transition flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008z" /></svg>
                                    </a>
                                </div>

                                <form action="/" method="POST" onsubmit="event.preventDefault(); confirmModal('Tem certeza?').then(ok => { if (ok) this.submit(); }); return false;">
                                    @csrf @method('DELETE')
                                    <input type="hidden" name="assistant_id" value="{{ $assistant->id }}">
                                    <button type="submit" class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-1.5 rounded-lg transition flex items-center justify-center" title="Excluir">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center py-12 text-gray-400">Nenhum assistente cadastrado.</div>
                    @endforelse
                </div>

                <div x-show="view === 'list'" x-transition class="light-surface bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 text-xs uppercase tracking-wider">
                                <th class="py-3 px-5 font-semibold">Nome do Assistente</th>
                                <th class="py-3 px-5 font-semibold">Status</th>
                                <th class="py-3 px-5 font-semibold text-right">Ações</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($assistants as $assistant)
                                <tr x-show="(filter === 'all') || (filter === 'active' && {{ $assistant->is_active ? 'true' : 'false' }}) || (filter === 'inactive' && {{ (!$assistant->is_active && ($assistant->status ?? null) !== 'maintenance') ? 'true' : 'false' }}) || (filter === 'maintenance' && {{ ($assistant->status ?? null) === 'maintenance' ? 'true' : 'false' }})"
                                    class="hover:bg-gray-50 transition duration-150 group">
                                    
                                    <td class="py-2 px-5">
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-bold text-gray-800 text-base">{{ $assistant->name }}</span>
                                            
                                            <a href="/?configure={{ $assistant->id }}" title="Configurar" onclick="sessionStorage.removeItem('scrollpos_config_{{ $assistant->id }}'); sessionStorage.removeItem('openmodal_config_{{ $assistant->id }}');" class="text-gray-500 hover:text-indigo-600 bg-gray-50 hover:bg-indigo-50 p-1.5 rounded-full transition border border-gray-200 hover:border-indigo-200 flex items-center justify-center shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" /></svg>
                                            </a>

                                            <button type="button" title="Testar Chat Público" onclick="openChatPopup({{ $assistant->id }})" class="text-indigo-600 hover:text-indigo-800 bg-indigo-50 hover:bg-indigo-100 p-1.5 rounded-full transition border border-indigo-100 flex items-center justify-center shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.522 1.522 0 011.037-.443 48.282 48.282 0 005.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" /></svg>
                                            </button>

                                            <button type="button" title="Copiar link do chat" onclick="copyChatLink({{ $assistant->id }})" class="text-gray-400 hover:text-indigo-600 p-1.5 rounded-full transition hover:bg-gray-100 shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 011.927-.184" /></svg>
                                            </button>
                                        </div>
                                    </td>

                                    <td class="py-2 px-5">
                                        @php
                                            $rowCurrentStatus = $assistant->status ?? ($assistant->is_active ? 'active' : 'inactive');
                                            $rowStatusMeta = [
                                                'active' => ['label' => 'Ativo', 'classes' => 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100', 'dot' => 'fill-emerald-500'],
                                                'inactive' => ['label' => 'Inativo', 'classes' => 'bg-gray-100 text-gray-600 border-gray-300 hover:bg-gray-200', 'dot' => 'fill-gray-400'],
                                                'maintenance' => ['label' => 'Manutenção', 'classes' => 'bg-amber-50 text-amber-700 border-amber-200 hover:bg-amber-100', 'dot' => 'fill-amber-500'],
                                            ];
                                        @endphp
                                        <div x-data="{ statusMenuOpen: false }" class="relative w-max">
                                            <button type="button" @click="statusMenuOpen = !statusMenuOpen" class="text-xs px-3 py-1 rounded-full font-semibold transition border flex items-center gap-1.5 w-max {{ $rowStatusMeta[$rowCurrentStatus]['classes'] }}">
                                                <svg class="w-1.5 h-1.5 {{ $rowStatusMeta[$rowCurrentStatus]['dot'] }}" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3" /></svg>
                                                {{ $rowStatusMeta[$rowCurrentStatus]['label'] }}
                                            </button>
                                            <div x-show="statusMenuOpen" x-cloak x-transition @click.away="statusMenuOpen = false" class="absolute left-0 mt-1 w-40 bg-white rounded-lg shadow-lg border border-gray-200 z-20 overflow-hidden">
                                                @foreach($rowStatusMeta as $rowStatusKey => $rowMeta)
                                                    @if($rowStatusKey !== $rowCurrentStatus)
                                                        <form action="/" method="POST">
                                                            @csrf @method('PATCH')
                                                            <input type="hidden" name="assistant_id" value="{{ $assistant->id }}">
                                                            <input type="hidden" name="status" value="{{ $rowStatusKey }}">
                                                            <button type="submit" class="w-full text-left text-xs px-3 py-2 hover:bg-gray-50 transition flex items-center gap-2 text-gray-700">
                                                                <svg class="w-2 h-2 {{ $rowMeta['dot'] }}" viewBox="0 0 8 8"><circle cx="4" cy="4" r="3" /></svg>
                                                                {{ $rowMeta['label'] }}
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </div>
                                    </td>

                                    <td class="py-2 px-5 text-right flex justify-end items-center gap-2 opacity-90 group-hover:opacity-100 transition">
                                        <a href="/?conversations_id={{ $assistant->id }}" class="dark-btn-fix bg-white border border-gray-200 hover:border-indigo-300 hover:text-indigo-700 text-gray-600 font-bold py-1.5 px-3 rounded-lg text-xs transition flex items-center justify-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 text-indigo-500"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.573 16.49 16.638 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                            Conversas
                                        </a>

                                        <a href="/?view=surveys&assistant_id={{ $assistant->id }}" class="dark-btn-fix bg-white border border-gray-200 hover:border-indigo-300 hover:text-indigo-700 text-gray-600 font-bold py-1.5 px-3 rounded-lg text-xs transition flex items-center justify-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z" /></svg> Pesquisas
                                        </a>

                                        <a href="/?view=agenda&assistant_id={{ $assistant->id }}" class="dark-btn-fix bg-white border border-gray-200 hover:border-indigo-300 hover:text-indigo-700 text-gray-600 font-bold py-1.5 px-3 rounded-lg text-xs transition flex items-center justify-center gap-1.5">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008z" /></svg> Agenda
                                        </a>
                                        
                                        <form action="/" method="POST" onsubmit="event.preventDefault(); confirmModal('Tem certeza?').then(ok => { if (ok) this.submit(); }); return false;">
                                            @csrf @method('DELETE')
                                            <input type="hidden" name="assistant_id" value="{{ $assistant->id }}">
                                            <button type="submit" class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-1.5 rounded-md transition text-xs flex items-center justify-center" title="Excluir">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" /></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center py-8 text-gray-400">Nenhum assistente cadastrado.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                </div>

                <!-- MODAL NOVO ASSISTENTE -->
                <div x-show="createAssistantModalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                    <div @click.away="createAssistantModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-sm w-full flex flex-col relative border border-slate-200">
                        <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                            <h3 class="text-base font-bold text-gray-800">Novo Assistente</h3>
                            <button type="button" @click="createAssistantModalOpen = false" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                        <form action="/" method="POST" class="p-5 space-y-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-semibold text-gray-700 mb-1">Nome do assistente</label>
                                <input type="text" name="name" placeholder="Ex: Vânia - Vendas" required autofocus class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                            </div>
                            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-2.5 rounded-lg transition shadow-sm flex items-center justify-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg> Criar Assistente
                            </button>
                        </form>
                    </div>
                </div>
                </div>
            @endif

            <!-- MODAL DE PRÉVIA DO CHAT PÚBLICO -->
            <div id="chatPreviewModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4">
                <div class="relative w-full max-w-[540px] h-[75vh] max-h-[640px] min-w-[320px] min-h-[400px] resize overflow-hidden shadow-2xl rounded-2xl bg-white" style="max-width: 95vw; max-height: 95vh;">
                    <button type="button" onclick="closeChatPopup()" class="absolute top-2 right-2 z-10 bg-white text-slate-600 hover:text-slate-900 rounded-full p-1.5 shadow-lg border border-slate-200">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                    <iframe id="chatPreviewFrame" src="about:blank" class="w-full h-full border-0"></iframe>
                </div>
            </div>

            @if(isset($conversationsAssistant) && $conversationsAssistant)
                <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/70 backdrop-blur-sm p-4"
                     x-data="{
                        clearContextModalOpen: false,
                        clearContextPhone: '',
                        clearContextSaving: false,
                        clearContextError: null,
                        clearContextResult: null,
                        async clearContext() {
                            this.clearContextSaving = true;
                            this.clearContextError = null;
                            try {
                                const res = await fetch('/assistants/{{ $conversationsAssistant->id }}/clear-context', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                    },
                                    body: JSON.stringify({ phone: this.clearContextPhone }),
                                });
                                const json = await res.json();
                                if (!res.ok) {
                                    this.clearContextError = json.errors ? Object.values(json.errors).flat().join(' ') : (json.message || 'Erro ao limpar.');
                                    return;
                                }
                                this.clearContextResult = json;
                            } catch (e) {
                                this.clearContextError = 'Erro de conexão. Tente novamente.';
                            } finally {
                                this.clearContextSaving = false;
                            }
                        },
                        selectedPhones: [],
                        allPhones: @js(collect($conversationThreads ?? [])->pluck('phone_number')->values()),
                        bulkDeleting: false,
                        toggleSelectAll() {
                            this.selectedPhones = this.selectedPhones.length === this.allPhones.length ? [] : [...this.allPhones];
                        },
                        async bulkDelete() {
                            if (this.selectedPhones.length === 0) return;
                            if (!(await confirmModal('Excluir o histórico de ' + this.selectedPhones.length + ' conversa(s) selecionada(s)? Essa ação não pode ser desfeita.'))) return;
                            this.bulkDeleting = true;
                            try {
                                const res = await fetch('/assistants/{{ $conversationsAssistant->id }}/clear-context', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'Accept': 'application/json',
                                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                    },
                                    body: JSON.stringify({ phones: this.selectedPhones }),
                                });
                                if (!res.ok) {
                                    const json = await res.json();
                                    alertModal(json.message || 'Erro ao excluir.');
                                    return;
                                }
                                window.location.href = '{{ ($configuring ?? null) ? "/?configure=" . $configuring->id . "&conversations_id=" . $conversationsAssistant->id : "/?conversations_id=" . $conversationsAssistant->id }}';
                            } catch (e) {
                                alertModal('Erro de conexão. Tente novamente.');
                            } finally {
                                this.bulkDeleting = false;
                            }
                        }
                     }">
                    <div class="bg-white rounded-2xl shadow-2xl max-w-6xl w-full flex flex-col relative border border-slate-200 h-[90vh] overflow-hidden">
                        
                        <div class="flex justify-between items-center border-b border-slate-100 p-4 px-6 bg-slate-50 shrink-0">
                            <div class="flex items-center gap-3">
                                <span class="p-2 bg-indigo-100 text-indigo-600 rounded-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-5 h-5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.573 16.49 16.638 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                </span>
                                <div>
                                    <h3 class="text-base font-bold text-slate-800">Conversas & Histórico — {{ $conversationsAssistant->name }}</h3>
                                    <p class="text-xs text-slate-500 font-medium">Veja os atendimentos e interações capturados pelo WhatsApp.</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1">
                                <button type="button" onclick="window.location.reload()" title="Atualizar" class="dark-btn-fix-neutral text-slate-400 hover:text-slate-600 p-2 rounded-lg hover:bg-slate-200 transition">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                                </button>
                                <a href="{{ ($configuring ?? null) ? '/?configure=' . $configuring->id : '/' }}" title="Fechar" class="dark-btn-fix-neutral text-slate-400 hover:text-slate-600 p-2 rounded-lg hover:bg-slate-200 transition">
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </a>
                            </div>
                        </div>

                        <div class="flex flex-1 overflow-hidden">

                            <div class="conv-sidebar w-1/3 border-r border-slate-200 bg-slate-50/50 overflow-y-auto">
                                <div class="p-3 border-b border-slate-200 flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" :checked="allPhones.length > 0 && selectedPhones.length === allPhones.length" @click="toggleSelectAll()" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-3.5 h-3.5" title="Selecionar todas">
                                        <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Atendimentos ({{ count($conversationThreads ?? []) }})</span>
                                    </div>
                                    <button type="button" x-show="selectedPhones.length > 0" x-cloak @click="bulkDelete()" :disabled="bulkDeleting"
                                            class="text-[11px] font-bold text-red-600 hover:text-red-800 transition flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                        </svg>
                                        <span x-text="'Excluir (' + selectedPhones.length + ')'"></span>
                                    </button>
                                </div>
                                <div class="divide-y divide-slate-100">
                                    @forelse($conversationThreads ?? [] as $thread)
                                        @php
                                            $threadDateObj = \Carbon\Carbon::parse($thread->last_activity)->setTimezone($assistantTz ?? 'America/Sao_Paulo')->locale('pt_BR');
                                            $threadDisplayDate = $threadDateObj->format('d/m/Y H:i');
                                        @endphp
                                        <a href="{{ ($configuring ?? null) ? '/?configure=' . $configuring->id . '&' : '/?' }}conversations_id={{ $conversationsAssistant->id }}&phone={{ $thread->phone_number }}"
                                            class="p-4 flex items-center gap-3 transition hover:bg-white {{ ($activePhone ?? '') === $thread->phone_number ? 'bg-white border-l-4 border-indigo-600 shadow-sm' : '' }}">
                                            <input type="checkbox" value="{{ $thread->phone_number }}" x-model="selectedPhones" @click.stop
                                                   class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-3.5 h-3.5 shrink-0">
                                            @if($thread->contact_name)
                                                <span class="w-9 h-9 shrink-0 rounded-full bg-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center">
                                                    {{ mb_strtoupper(mb_substr($thread->contact_name, 0, 1)) }}
                                                </span>
                                            @endif
                                            <div class="min-w-0 flex-1 flex items-center justify-between gap-2">
                                                <div class="min-w-0">
                                                    @if($thread->contact_name)
                                                        <p class="font-bold text-slate-800 text-sm truncate">{{ $thread->contact_name }}</p>
                                                        <span class="text-[11px] text-slate-500 font-medium">+{{ $thread->phone_number }}</span>
                                                    @else
                                                        <p class="font-bold text-slate-800 text-sm truncate">+{{ $thread->phone_number }}</p>
                                                    @endif
                                                    <span class="text-[10px] text-slate-400 font-medium block mt-0.5">Última fala: {{ $threadDisplayDate }}</span>
                                                </div>
                                                <span class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded-full font-bold border border-slate-200 shrink-0">{{ $thread->total_messages }} msgs</span>
                                            </div>
                                        </a>
                                    @empty
                                        <div class="p-8 text-center text-xs text-slate-400">Nenhuma conversa gravada no banco.</div>
                                    @endforelse
                                </div>
                            </div>

                            <div class="w-2/3 bg-slate-100 flex flex-col justify-between overflow-hidden">
                                @if(isset($activePhone) && $activePhone && isset($activeThreadMessages) && count($activeThreadMessages) > 0)
                                    <div class="p-3 bg-white border-b border-slate-200 flex justify-between items-center text-xs font-semibold text-slate-700 shrink-0 shadow-sm z-10 relative">
                                        <div class="flex items-center gap-2.5">
                                            @if($activeContactName ?? null)
                                                <span class="w-8 h-8 shrink-0 rounded-full bg-indigo-100 text-indigo-700 font-bold text-xs flex items-center justify-center">
                                                    {{ mb_strtoupper(mb_substr($activeContactName, 0, 1)) }}
                                                </span>
                                            @endif
                                            <div>
                                                @if($activeContactName ?? null)
                                                    <p class="font-bold text-slate-800 leading-tight">{{ $activeContactName }}</p>
                                                    <span class="text-slate-400 font-medium text-[11px]">+{{ $activePhone }}</span>
                                                @else
                                                    <p class="font-bold text-slate-800 leading-tight">+{{ $activePhone }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <button type="button" @click="clearContextModalOpen = true; clearContextPhone = @js($activePhone); clearContextError = null; clearContextResult = null"
                                                    class="text-slate-400 hover:text-red-600 transition flex items-center gap-1" title="Limpar contexto deste número">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                                </svg>
                                            </button>
                                            <span class="text-slate-400 text-[11px]">{{ count($activeThreadMessages) }} interações</span>
                                        </div>
                                    </div>

                                    <div x-data x-ref="chatBox" x-init="$nextTick(() => { $refs.chatBox.scrollTop = $refs.chatBox.scrollHeight; })" class="p-4 overflow-y-auto space-y-3 flex-1 scroll-smooth">
                                        
                                        @php $lastDate = null; @endphp

                                        @foreach($activeThreadMessages as $msg)
                                            @php
                                                $carbonDate = \Carbon\Carbon::parse($msg->created_at)->setTimezone($assistantTz ?? 'America/Sao_Paulo')->locale('pt_BR');
                                                $currentDate = $carbonDate->format('Y-m-d');
                                                $displayDate = ucfirst($carbonDate->translatedFormat('l, d \d\e F \d\e Y'));
                                                $displayTime = $carbonDate->format('H:i:s');
                                            @endphp

                                            @if($currentDate !== $lastDate)
                                                <div class="flex justify-center my-5">
                                                    <span class="bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-100 text-[10px] font-bold tracking-wide px-3 py-1 rounded-lg border border-slate-300 dark:border-slate-600 shadow-sm">
                                                        {{ $displayDate }}
                                                    </span>
                                                </div>
                                                @php $lastDate = $currentDate; @endphp
                                            @endif

                                            @if($msg->role === 'user')
                                                <div class="flex justify-end">
                                                    <div class="bg-indigo-600 text-white rounded-2xl rounded-tr-none p-3 max-w-md text-xs shadow-sm relative group">
                                                        <p class="whitespace-pre-line leading-relaxed">{{ $msg->content }}</p>
                                                        <span class="text-[9.5px] text-indigo-200 block text-right mt-1.5 font-medium tracking-wide">{{ $displayTime }}</span>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="flex justify-start">
                                                    <div class="bg-white text-slate-800 border border-slate-200 rounded-2xl rounded-tl-none p-3 max-w-md text-xs shadow-sm relative group">
                                                        <p class="whitespace-pre-line leading-relaxed">{{ $msg->content }}</p>
                                                        <span class="text-[9.5px] text-slate-400 block text-left mt-1.5 font-medium tracking-wide">{{ $displayTime }}</span>
                                                    </div>
                                                </div>
                                            @endif
                                        @endforeach

                                    </div>
                                @else
                                    <div class="flex-1 flex flex-col items-center justify-center text-slate-400 text-xs p-8">
                                        <svg class="w-12 h-12 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0011.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" /></svg>
                                        Selecione um contato na lista à esquerda para carregar o histórico.
                                    </div>
                                @endif

                            </div>
                        </div>

                    </div>

                    <!-- MODAL LIMPAR CONTEXTO (a partir da tela de Conversas) -->
                    <div x-show="clearContextModalOpen" x-cloak x-transition class="fixed inset-0 z-[60] flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                        <div @click.away="clearContextModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-sm w-full p-6 relative border border-slate-200">
                            <h3 class="text-base font-bold text-gray-800 mb-1">Limpar Contexto de Conversa</h3>
                            <p class="text-xs text-gray-500 mb-4">Apaga o histórico de chat, pesquisa pendente, automação de retomada e logs deste número, só para este assistente.</p>

                            <div x-show="clearContextError" x-cloak class="bg-red-50 border border-red-200 text-red-700 text-xs px-3 py-2 rounded-lg mb-3" x-text="clearContextError"></div>

                            <template x-if="!clearContextResult">
                                <div>
                                    <label class="block text-[11px] font-bold text-gray-700 uppercase mb-1">Número</label>
                                    <input type="text" x-model="clearContextPhone" @keydown.enter="clearContext()" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm mb-5 outline-none focus:border-indigo-500">
                                    <div class="flex justify-end gap-2">
                                        <button type="button" @click="clearContextModalOpen = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-lg transition">Cancelar</button>
                                        <button type="button" @click="clearContext()" :disabled="clearContextSaving || !clearContextPhone" :class="(clearContextSaving || !clearContextPhone) ? 'opacity-50 cursor-not-allowed' : ''" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-lg transition">
                                            <span x-text="clearContextSaving ? 'Limpando...' : 'Limpar'"></span>
                                        </button>
                                    </div>
                                </div>
                            </template>

                            <template x-if="clearContextResult">
                                <div>
                                    <ul class="text-xs text-gray-700 space-y-1.5 mb-5 bg-gray-50 rounded-lg p-3 border border-gray-200">
                                        <li>📨 <span x-text="clearContextResult.chat_messages" class="font-bold"></span> mensagens de chat removidas</li>
                                        <li>🤖 <span x-text="clearContextResult.automation_followups" class="font-bold"></span> registros de automação removidos</li>
                                        <li>📋 <span x-text="clearContextResult.survey_responses" class="font-bold"></span> respostas de pesquisa pendentes removidas</li>
                                        <li>🙍 <span x-text="clearContextResult.contact_names" class="font-bold"></span> nomes salvos removidos</li>
                                        <li>🧾 <span x-text="clearContextResult.webhook_logs" class="font-bold"></span> logs removidos</li>
                                    </ul>
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ ($configuring ?? null) ? '/?configure=' . $configuring->id . '&conversations_id=' . $conversationsAssistant->id : '/?conversations_id=' . $conversationsAssistant->id }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg transition">Fechar e atualizar</a>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            @endif

        </div>
@endsection