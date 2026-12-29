@extends('layouts.app')

@section('title', 'Configurações Avançadas - ' . $assistant->name)

@section('content')
        <div class="container mx-auto px-6 sm:px-10 lg:px-16 max-w-6xl py-4"
            x-data="{
                timezoneModalOpen: false,
                webhookModalOpen: false,
                schedulingModalOpen: false,
                googleModalOpen: false,
                attachmentsModalOpen: false,
                chatModalOpen: false,
                snapTimezone: '',
                snapWebhook: '',
                snapScheduling: '',
                snapGoogle: '',
                snapAttachments: '',
                snapChat: '',
                chatAvatarRemoved: false,
                saving: false,
                savingHoliday: false,
                newHolidayName: '',
                newHolidayDate: '',
                newHolidayRecurring: false,
                holidaysList: @js($holidays->map(fn($h) => ['id' => $h->id, 'name' => $h->name, 'date_formatted' => $h->date->format('d/m/Y'), 'is_recurring' => $h->is_recurring])->values()),
                currentTz: @js($currentTz),
                tzClockText: '',
                updateTzClock() {
                    try {
                        this.tzClockText = new Date().toLocaleTimeString('pt-BR', { timeZone: this.currentTz, hour: '2-digit', minute: '2-digit' });
                    } catch (e) {
                        this.tzClockText = '';
                    }
                },

                async saveSettings() {
                    if (this.saving) return;
                    this.saving = true;
                    try {
                        const formData = new FormData(document.getElementById('settingsForm'));
                        const res = await fetch('/?view=settings', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                            body: formData,
                        });
                        const data = await res.json();
                        if (res.status === 422 && data.errors) {
                            alertModal(Object.values(data.errors).flat().join(' '));
                        } else {
                            if (res.ok && formData.get('timezone')) {
                                this.currentTz = formData.get('timezone');
                                this.updateTzClock();
                            }
                            if (res.ok) {
                                // Depois de salvar, atualiza a foto do modal aberto - senao fechar logo em
                                // seguida pelo X acharia que ainda ha algo nao salvo e perguntaria à toa.
                                if (this.timezoneModalOpen) this.snapTimezone = this.snapshotForm(document.getElementById('timezoneModalBody'));
                                if (this.webhookModalOpen) this.snapWebhook = this.snapshotForm(document.getElementById('webhookModalBody'));
                                if (this.schedulingModalOpen) this.snapScheduling = this.snapshotForm(document.getElementById('schedulingModalBody'));
                                if (this.googleModalOpen) this.snapGoogle = this.snapshotForm(document.getElementById('googleModalBody'));
                                if (this.attachmentsModalOpen) this.snapAttachments = this.snapshotForm(document.getElementById('attachmentsModalBody'));
                                if (this.chatModalOpen) this.snapChat = this.snapshotForm(document.getElementById('chatModalBody'));
                            }
                            Alpine.store('toast').show(data.message || 'Configurações atualizadas!', res.ok ? 'success' : 'error');
                        }
                    } catch (e) {
                        Alpine.store('toast').show('Erro ao salvar configurações.', 'error');
                    } finally {
                        this.saving = false;
                    }
                },

                async addHoliday() {
                    if (!this.newHolidayName.trim() || !this.newHolidayDate) {
                        alertModal('Preencha o nome e a data do feriado.');
                        return;
                    }
                    this.savingHoliday = true;
                    try {
                        const formData = new FormData();
                        formData.append('view', 'settings');
                        formData.append('action', 'add_holiday');
                        formData.append('assistant_id', '{{ $assistant->id }}');
                        formData.append('holiday_name', this.newHolidayName);
                        formData.append('holiday_date', this.newHolidayDate);
                        if (this.newHolidayRecurring) formData.append('holiday_recurring', '1');
                        const res = await fetch('/', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                            body: formData,
                        });
                        const data = await res.json();
                        if (res.ok && data.holiday) {
                            this.holidaysList.push(data.holiday);
                            this.newHolidayName = '';
                            this.newHolidayDate = '';
                            this.newHolidayRecurring = false;
                        }
                        Alpine.store('toast').show(data.message || 'Feriado cadastrado!', res.ok ? 'success' : 'error');
                    } catch (e) {
                        Alpine.store('toast').show('Erro ao cadastrar feriado.', 'error');
                    } finally {
                        this.savingHoliday = false;
                    }
                },

                async deleteHoliday(id) {
                    if (!(await confirmModal('Remover este feriado?'))) return;
                    try {
                        const formData = new FormData();
                        formData.append('view', 'settings');
                        formData.append('action', 'delete_holiday');
                        formData.append('assistant_id', '{{ $assistant->id }}');
                        formData.append('holiday_id', id);
                        const res = await fetch('/', {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                            body: formData,
                        });
                        const data = await res.json();
                        if (res.ok) {
                            this.holidaysList = this.holidaysList.filter(h => h.id !== id);
                        }
                        Alpine.store('toast').show(data.message || 'Feriado removido!', res.ok ? 'success' : 'error');
                    } catch (e) {
                        Alpine.store('toast').show('Erro ao remover feriado.', 'error');
                    }
                },

                persistOpenModal(name, isOpen) {
                    const key = 'openmodal_settings_{{ $assistant->id }}';
                    if (isOpen) {
                        sessionStorage.setItem(key, name);
                    } else if (sessionStorage.getItem(key) === name) {
                        sessionStorage.removeItem(key);
                    }
                },

                restoreOpenModal() {
                    const key = 'openmodal_settings_{{ $assistant->id }}';
                    const saved = sessionStorage.getItem(key);
                    if (saved === 'timezone') this.openModal('timezoneModalOpen', 'timezoneModalBody', 'snapTimezone');
                    if (saved === 'webhook') this.openModal('webhookModalOpen', 'webhookModalBody', 'snapWebhook');
                    if (saved === 'scheduling') this.openModal('schedulingModalOpen', 'schedulingModalBody', 'snapScheduling');
                    if (saved === 'google') this.openModal('googleModalOpen', 'googleModalBody', 'snapGoogle');
                    if (saved === 'attachments') this.openModal('attachmentsModalOpen', 'attachmentsModalBody', 'snapAttachments');
                    if (saved === 'chat') this.openModal('chatModalOpen', 'chatModalBody', 'snapChat');
                    this.$watch('timezoneModalOpen', v => this.persistOpenModal('timezone', v));
                    this.$watch('webhookModalOpen', v => this.persistOpenModal('webhook', v));
                    this.$watch('schedulingModalOpen', v => this.persistOpenModal('scheduling', v));
                    this.$watch('googleModalOpen', v => this.persistOpenModal('google', v));
                    this.$watch('attachmentsModalOpen', v => this.persistOpenModal('attachments', v));
                    this.$watch('chatModalOpen', v => this.persistOpenModal('chat', v));
                },

                snapshotForm(root) {
                    if (!root) return '';
                    return Array.from(root.querySelectorAll('input, select, textarea')).map(el => {
                        if (el.type === 'checkbox' || el.type === 'radio') return el.name + '=' + el.checked;
                        return (el.name || el.id) + '=' + el.value;
                    }).join('&');
                },

                previewChatAvatar(input) {
                    const file = input.files && input.files[0];
                    if (!file) return;
                    this.chatAvatarRemoved = false;
                    document.getElementById('chatAvatarPreviewImg').src = URL.createObjectURL(file);
                    document.getElementById('chatAvatarPreviewImg').classList.remove('hidden');
                    document.getElementById('chatAvatarPlaceholder').classList.add('hidden');
                },

                removeChatAvatar() {
                    this.chatAvatarRemoved = true;
                    document.getElementById('chat_avatar_input').value = '';
                    document.getElementById('chatAvatarPreviewImg').classList.add('hidden');
                    document.getElementById('chatAvatarPlaceholder').classList.remove('hidden');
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
                    this.persistOpenModal(persistName, false);
                    window.location.reload();
                },
            }"
            x-init="restoreOpenModal(); updateTzClock(); setInterval(() => updateTzClock(), 30000)">

            <form id="settingsForm" action="/?view=settings" method="POST">
                @csrf
                <input type="hidden" name="assistant_id" value="{{ $assistant->id }}">

                <!-- CABEÇALHO -->
                <div class="sticky top-0 z-10 bg-gray-50 py-2 mb-3 border-b border-gray-200 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <a href="/?configure={{ $assistant->id }}" class="dark-btn-fix text-indigo-600 hover:text-indigo-800 font-semibold flex items-center gap-1.5 text-sm transition bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 rounded-lg border border-indigo-100 shadow-sm">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg> Voltar
                        </a>
                        <div class="h-6 w-px bg-gray-300 hidden md:block"></div>
                        <div>
                            <h1 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-indigo-500 shrink-0">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085" />
                                </svg>
                                Configurações Avançadas — {{ $assistant->name }}
                                <a href="/chat/{{ $assistant->id }}" target="_blank" title="Testar Chat Público" class="text-gray-400 hover:text-indigo-600 p-1 rounded-md hover:bg-indigo-50 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.087.16 2.185.283 3.293.369V21l4.076-4.076a1.522 1.522 0 011.037-.443 48.282 48.282 0 005.68-.494c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" /></svg>
                                </a>
                                <button type="button" title="Copiar link do chat" onclick="navigator.clipboard.writeText(window.location.origin + '/chat/{{ $assistant->id }}').then(() => alertModal('Link copiado!')).catch(() => alertModal('Não foi possível copiar o link.'))" class="text-gray-400 hover:text-indigo-600 p-1 rounded-md hover:bg-indigo-50 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M15.666 3.888A2.25 2.25 0 0013.5 2.25h-3c-1.03 0-1.9.693-2.166 1.638m7.332 0c.055.194.084.4.084.612v0a.75.75 0 01-.75.75H9a.75.75 0 01-.75-.75v0c0-.212.03-.418.084-.612m7.332 0c.646.049 1.288.11 1.927.184 1.1.128 1.907 1.077 1.907 2.185V19.5a2.25 2.25 0 01-2.25 2.25H6.75A2.25 2.25 0 014.5 19.5V6.757c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 011.927-.184" /></svg>
                                </button>
                                <a href="/?configure={{ $assistant->id }}&conversations_id={{ $assistant->id }}" title="Conversas" class="text-gray-400 hover:text-indigo-600 p-1 rounded-md hover:bg-indigo-50 transition">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.573 16.49 16.638 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                                </a>
                            </h1>
                            <p class="text-xs text-gray-500 mt-0.5">Gerencie fuso horário, agendamento, integrações e anexos para este assistente.</p>
                        </div>
                    </div>
                </div>

                <!-- PAINEL DE BOTÕES -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-3">
                    <button type="button" @click="openModal('timezoneModalOpen', 'timezoneModalBody', 'snapTimezone')" class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2">
                        <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            <span x-show="tzClockText" x-text="tzClockText" x-cloak class="absolute -top-2 -right-4 bg-white border border-gray-200 rounded-full px-1.5 py-0.5 text-[9px] font-bold text-emerald-600 shadow-sm whitespace-nowrap"></span>
                        </span>
                        <span class="font-bold text-gray-800 text-sm">Fuso Horário</span>
                    </button>

                    <button type="button" @click="openModal('webhookModalOpen', 'webhookModalBody', 'snapWebhook')" class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2">
                        <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" /></svg>
                            <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white {{ !empty($webhookUrl) ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                        </span>
                        <span class="font-bold text-gray-800 text-sm">Webhook Multiagentes</span>
                    </button>

                    <button type="button" @click="openModal('schedulingModalOpen', 'schedulingModalBody', 'snapScheduling')" class="bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2">
                        <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008z" /></svg>
                            <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white {{ ($schedulingEnabled ?? '1') == '1' ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                        </span>
                        <span class="font-bold text-gray-800 text-sm">Regras & Diretrizes de Agendamento</span>
                    </button>
                </div>

                <div class="flex flex-wrap justify-center gap-3 mb-4">
                    <button type="button" @click="openModal('googleModalOpen', 'googleModalBody', 'snapGoogle')" class="w-full sm:w-72 bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2">
                        <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 9v9a2.25 2.25 0 002.25 2.25z" /></svg>
                            <span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 rounded-full border-2 border-white {{ !empty($googleRefreshToken) ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                        </span>
                        <span class="font-bold text-gray-800 text-sm">Google Calendar & Meet</span>
                    </button>

                    <button type="button" @click="openModal('attachmentsModalOpen', 'attachmentsModalBody', 'snapAttachments')" class="w-full sm:w-72 bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2">
                        <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13" /></svg>
                            <span class="absolute -top-2 -right-4 bg-white border border-gray-200 rounded-full px-1.5 py-0.5 text-[9px] font-bold text-indigo-600 shadow-sm whitespace-nowrap">{{ $maxFileSize ?? '4' }} MB</span>
                        </span>
                        <span class="font-bold text-gray-800 text-sm">Controle de Anexos</span>
                    </button>

                    <button type="button" @click="openModal('chatModalOpen', 'chatModalBody', 'snapChat')" class="w-full sm:w-72 bg-white p-5 rounded-xl shadow-sm border border-gray-200 hover:border-indigo-300 hover:shadow-md transition flex flex-col items-center text-center gap-2">
                        <span class="w-11 h-11 rounded-full bg-indigo-50 text-indigo-600 flex items-center justify-center relative">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" /></svg>
                        </span>
                        <span class="font-bold text-gray-800 text-sm">Chat</span>
                    </button>
                </div>

                <!-- MODAL FUSO HORÁRIO -->
                <div x-show="timezoneModalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                    <div @click.away="if (!$store.alertDialog.visible && !$store.confirmDialog.visible) timezoneModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-md w-full max-h-[85vh] flex flex-col relative border border-slate-200">
                        <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Fuso Horário
                            </h3>
                            <button type="button" @click="confirmCloseModal('timezoneModalOpen', 'timezoneModalBody', 'snapTimezone', 'timezone')" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                        <div id="timezoneModalBody" class="flex-1 min-h-0 overflow-auto p-5">
                            <div x-data="{
                                open: false,
                                search: '',
                                selected: '{{ $currentTz }}',
                                allTimezones: {{ json_encode($timezones) }},
                                get filteredTimezones() {
                                    if (this.search.length < 3) return this.allTimezones;
                                    return this.allTimezones.filter(tz => tz.toLowerCase().includes(this.search.toLowerCase()));
                                }
                            }" class="relative">
                                <input type="hidden" form="settingsForm" name="timezone" :value="selected">

                                <label class="block text-xs font-semibold text-gray-700 mb-1">Fuso Padrão</label>

                                <button type="button" @click="open = !open" class="w-full bg-white border border-gray-300 rounded-lg p-2.5 text-xs font-medium text-gray-800 flex justify-between items-center focus:ring-2 focus:ring-indigo-500 outline-none shadow-sm">
                                    <span x-text="selected" class="dark-force-white truncate font-semibold text-indigo-600"></span>
                                    <svg class="w-4 h-4 text-gray-400 shrink-0 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                </button>

                                <div x-show="open" @click.away="open = false" x-cloak class="absolute left-0 right-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-xl z-50 p-2 max-h-60 overflow-hidden flex flex-col">
                                    <input type="text" x-model="search" placeholder="Digite 3+ letras..." class="w-full border border-gray-300 rounded-md p-2 text-xs mb-2 outline-none focus:border-indigo-500">
                                    <div class="overflow-y-auto max-h-40 custom-scroll">
                                        <template x-for="tz in filteredTimezones" :key="tz">
                                            <button type="button" @click.stop="selected = tz; open = false; search = ''" class="w-full text-left px-2.5 py-1.5 text-xs text-gray-700 hover:bg-indigo-50 hover:text-indigo-600 rounded transition font-medium truncate block" :class="selected === tz ? 'bg-indigo-50 text-indigo-600 font-bold' : ''" x-text="tz"></button>
                                        </template>
                                        <div x-show="filteredTimezones.length === 0" class="text-xs text-gray-400 p-2 text-center">Nenhum fuso encontrado.</div>
                                    </div>
                                </div>
                            </div>
                            <p class="text-xs text-gray-400 mt-4 leading-relaxed">
                                Agendamentos, logs e mensagens utilizarão este fuso horário oficial.
                            </p>
                        </div>
                        <div class="flex justify-end p-4 border-t border-gray-100 shrink-0">
                            <button type="button" @click="saveSettings()" :disabled="saving" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition text-sm flex items-center gap-2">
                                <svg x-show="!saving" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                <span x-show="saving" class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                                <span x-text="saving ? 'Salvando...' : 'Salvar'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- MODAL WEBHOOK MULTIAGENTES -->
                <div x-show="webhookModalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                    <div @click.away="if (!$store.alertDialog.visible && !$store.confirmDialog.visible) webhookModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-lg w-full max-h-[85vh] flex flex-col relative border border-slate-200">
                        <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-.622l1.757-1.757a4.5 4.5 0 00-6.364-6.364l-4.5 4.5a4.5 4.5 0 001.242 7.244" /></svg>
                                Webhook Multiagentes
                            </h3>
                            <button type="button" @click="confirmCloseModal('webhookModalOpen', 'webhookModalBody', 'snapWebhook', 'webhook')" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                        <div id="webhookModalBody" class="flex-1 min-h-0 overflow-auto p-5 space-y-2">
                            <label for="omni_webhook_url" class="block text-xs font-semibold text-gray-700">URL / Path do Webhook (`webhook_multiagents.php`)</label>
                            <input type="text" form="settingsForm" name="omni_webhook_url" id="omni_webhook_url" value="{{ $webhookUrl }}" placeholder="https://seu-dominio.com/caminho/" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs font-mono text-gray-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <p class="text-xs text-gray-400 mt-2 leading-relaxed">
                                A barra final `/` será garantida automaticamente. Deixe em branco para desativar.
                            </p>
                        </div>
                        <div class="flex justify-end p-4 border-t border-gray-100 shrink-0">
                            <button type="button" @click="saveSettings()" :disabled="saving" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition text-sm flex items-center gap-2">
                                <svg x-show="!saving" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                <span x-show="saving" class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                                <span x-text="saving ? 'Salvando...' : 'Salvar'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- MODAL REGRAS & DIRETRIZES DE AGENDAMENTO -->
                <div x-show="schedulingModalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                    <div @click.away="if (!$store.alertDialog.visible && !$store.confirmDialog.visible) schedulingModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-4xl w-full max-h-[88vh] flex flex-col relative border border-slate-200">
                        <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5m-9-6h.008v.008H12v-.008zM12 15h.008v.008H12V15zm0 2.25h.008v.008H12v-.008z" /></svg>
                                Regras & Diretrizes de Agendamento
                            </h3>
                            <button type="button" @click="confirmCloseModal('schedulingModalOpen', 'schedulingModalBody', 'snapScheduling', 'scheduling')" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                        <div id="schedulingModalBody" class="flex-1 min-h-0 overflow-auto p-5">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                <div class="md:col-span-1">
                                    <label for="scheduling_enabled" class="block text-xs font-semibold text-gray-700 mb-1">Módulo de Agendamento</label>
                                    <select form="settingsForm" name="scheduling_enabled" id="scheduling_enabled" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs font-medium text-gray-800 focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                                        <option value="1" {{ ($schedulingEnabled ?? '1') == '1' ? 'selected' : '' }}>Habilitado</option>
                                        <option value="0" {{ ($schedulingEnabled ?? '1') == '0' ? 'selected' : '' }}>Desabilitado</option>
                                    </select>
                                    <p class="text-[11px] text-gray-400 mt-1">Define se o assistente deve propor reuniões ativamente.</p>
                                </div>

                                <div class="md:col-span-2">
                                    <label for="default_department_id" class="block text-xs font-semibold text-gray-700 mb-1">Setor Padrão / Prioritário para Agendamentos</label>
                                    <select form="settingsForm" name="default_department_id" id="default_department_id" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs font-medium text-gray-800 focus:ring-2 focus:ring-indigo-500 outline-none bg-white">
                                        <option value="">Nenhum (Deixar a IA perguntar sem assumir padrão)</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}" {{ ($defaultDepartmentId ?? '') == $dept->id ? 'selected' : '' }}>
                                                {{ $dept->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="text-[11px] text-gray-400 mt-1">O setor selecionado será assumido como padrão pela IA durante o fluxo de agendamento.</p>
                                </div>

                                <div class="md:col-span-1">
                                    <label for="meeting_duration_minutes" class="block text-xs font-semibold text-gray-700 mb-1">Duração da Reunião (minutos)</label>
                                    <input type="number" form="settingsForm" name="meeting_duration_minutes" id="meeting_duration_minutes" min="15" step="5" value="{{ $meetingDurationMinutes ?? 60 }}" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs font-medium text-gray-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                                    <p class="text-[11px] text-gray-400 mt-1">Usada pra calcular o horário de término e verificar conflitos de agenda.</p>
                                </div>

                                <div class="md:col-span-1">
                                    <label class="block text-xs font-semibold text-gray-700 mb-1">Horário de Atendimento</label>
                                    <div class="flex items-center gap-2">
                                        <input type="time" form="settingsForm" name="business_hours_start" value="{{ $businessHoursStart ?? '09:00' }}" required class="w-full border border-gray-300 rounded-lg p-2.5 text-xs font-medium text-gray-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                                        <span class="text-xs text-gray-400">às</span>
                                        <input type="time" form="settingsForm" name="business_hours_end" value="{{ $businessHoursEnd ?? '17:00' }}" required class="w-full border border-gray-300 rounded-lg p-2.5 text-xs font-medium text-gray-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                                    </div>
                                    <p class="text-[11px] text-gray-400 mt-1">Reuniões fora dessa janela são recusadas automaticamente, mesmo que o horário esteja livre.</p>
                                </div>

                                <div class="md:col-span-1 flex items-end pb-1">
                                    <label class="flex items-center gap-2 text-xs font-semibold text-gray-700 cursor-pointer">
                                        <input type="checkbox" form="settingsForm" name="business_block_weekends" value="1" {{ ($businessBlockWeekends ?? '1') == '1' ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                                        Não agendar aos sábados e domingos
                                    </label>
                                </div>

                                <div class="md:col-span-3 border-t border-gray-100 pt-5">
                                    <label class="block text-xs font-semibold text-gray-700 mb-1 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" /></svg>
                                        Feriados (dias sem agendamento)
                                    </label>

                                    <div class="grid grid-cols-1 md:grid-cols-[1fr_auto_auto_auto] gap-3 items-end mb-3">
                                        <div>
                                            <input type="text" x-model="newHolidayName" placeholder="Nome (ex: Natal)" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-xs outline-none focus:border-indigo-500">
                                        </div>
                                        <div>
                                            <input type="date" x-model="newHolidayDate" class="border border-gray-300 rounded-lg px-3 py-2 text-xs outline-none focus:border-indigo-500">
                                        </div>
                                        <label class="flex items-center gap-2 text-xs font-semibold text-gray-700 pb-2.5 cursor-pointer whitespace-nowrap">
                                            <input type="checkbox" x-model="newHolidayRecurring" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-4 h-4">
                                            Repete todo ano
                                        </label>
                                        <button type="button" @click="addHoliday()" :disabled="savingHoliday" class="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold py-2.5 px-4 rounded-lg transition whitespace-nowrap">
                                            <span x-text="savingHoliday ? 'Adicionando...' : '+ Adicionar'"></span>
                                        </button>
                                    </div>
                                    <p class="text-[11px] text-gray-400 mb-3">"Repete todo ano" bloqueia sempre esse dia/mês (ex: 25/12), qualquer que seja o ano. Sem marcar, bloqueia só essa data exata (ex: Carnaval de um ano específico, que muda de data).</p>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-1.5">
                                        <template x-for="holiday in holidaysList" :key="holiday.id">
                                            <div class="flex items-center justify-between bg-gray-50 border border-gray-200 rounded-lg px-3 py-2">
                                                <div class="text-xs text-gray-700">
                                                    <span class="font-bold" x-text="holiday.name"></span>
                                                    <span class="text-gray-400 ml-2" x-text="holiday.date_formatted"></span>
                                                    <span x-show="holiday.is_recurring" class="text-[10px] px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-600 border border-indigo-100 ml-2">Todo ano</span>
                                                </div>
                                                <button type="button" @click="deleteHoliday(holiday.id)" class="text-gray-400 hover:text-red-500 hover:bg-red-50 p-1.5 rounded-lg transition" title="Remover">
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                                </button>
                                            </div>
                                        </template>
                                        <p x-show="holidaysList.length === 0" class="text-xs text-gray-400 md:col-span-2 text-center py-4">Nenhum feriado cadastrado ainda.</p>
                                    </div>
                                </div>

                                <div class="md:col-span-3">
                                    <label for="scheduling_custom_prompt" class="block text-xs font-semibold text-gray-700 mb-1">Instruções Customizadas para Agendamento (Opcional)</label>
                                    <textarea
                                        form="settingsForm"
                                        name="scheduling_custom_prompt"
                                        id="scheduling_custom_prompt"
                                        x-data="{
                                            resize() {
                                                $el.style.height = 'auto';
                                                $el.style.height = Math.max($el.scrollHeight, 90) + 'px';
                                            }
                                        }"
                                        x-init="$nextTick(() => resize())"
                                        x-effect="schedulingModalOpen; $nextTick(() => resize())"
                                        @input="resize()"
                                        rows="3"
                                        placeholder="Ex: Sempre reforce que nossas reuniões duram 30 minutos. Se o cliente for do setor de TI, informe que a equipe de Produtos também pode participar."
                                        class="w-full border border-gray-300 rounded-lg p-2.5 text-xs font-sans text-gray-800 focus:ring-2 focus:ring-indigo-500 outline-none resize-none overflow-hidden"
                                    >{{ $schedulingCustomPrompt ?? '' }}</textarea>
                                    <p class="text-[11px] text-gray-400 mt-1">Orientações específicas que serão injetadas dinamicamente no prompt do assistente para conduzir os agendamentos.</p>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end p-4 border-t border-gray-100 shrink-0">
                            <button type="button" @click="saveSettings()" :disabled="saving" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition text-sm flex items-center gap-2">
                                <svg x-show="!saving" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                <span x-show="saving" class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                                <span x-text="saving ? 'Salvando...' : 'Salvar'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- MODAL GOOGLE CALENDAR & MEET -->
                <div x-show="googleModalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                    <div @click.away="if (!$store.alertDialog.visible && !$store.confirmDialog.visible) googleModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-2xl w-full max-h-[85vh] flex flex-col relative border border-slate-200">
                        <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-4.72a.75.75 0 011.28.53v11.38a.75.75 0 01-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25h-9A2.25 2.25 0 002.25 9v9a2.25 2.25 0 002.25 2.25z" /></svg>
                                Integração Google Calendar & Meet
                            </h3>
                            <button type="button" @click="confirmCloseModal('googleModalOpen', 'googleModalBody', 'snapGoogle', 'google')" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                        <div id="googleModalBody" class="flex-1 min-h-0 overflow-auto p-5">
                            <a href="/?view=settings&action=google_redirect&assistant_id={{ $assistant->id }}" class="bg-white hover:bg-gray-50 border border-gray-300 text-gray-700 font-bold py-2 px-4 rounded-lg text-xs transition shadow-sm flex items-center justify-center gap-2 shrink-0 w-full mb-5">
                                @if(!empty($googleRefreshToken))
                                    <span class="text-emerald-600 font-bold flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                        Conta Conectada (Reconectar)
                                    </span>
                                @else
                                    <span>Conectar Conta do Google</span>
                                @endif
                            </a>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="google_client_id" class="block text-xs font-semibold text-gray-700 mb-1">Google Client ID</label>
                                    <input type="text" form="settingsForm" name="google_client_id" id="google_client_id" value="{{ $googleClientId ?? '' }}" placeholder="SEU_CLIENT_ID.apps.googleusercontent.com" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs font-mono text-gray-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                                </div>

                                <div>
                                    <label for="google_client_secret" class="block text-xs font-semibold text-gray-700 mb-1">Google Client Secret</label>
                                    <input type="password" form="settingsForm" name="google_client_secret" id="google_client_secret" value="{{ $googleClientSecret ?? '' }}" placeholder="GOCSPX-xxxxxxxxxxxxxxxx" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs font-mono text-gray-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                                </div>

                                <div>
                                    <label for="google_calendar_id" class="block text-xs font-semibold text-gray-700 mb-1">ID do Calendário (padrão: primary)</label>
                                    <input type="text" form="settingsForm" name="google_calendar_id" id="google_calendar_id" value="{{ $googleCalendarId ?? 'primary' }}" placeholder="primary ou seu-email@empresa.com" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs font-mono text-gray-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                                </div>

                                <div>
                                    <label for="google_refresh_token" class="block text-xs font-semibold text-gray-700 mb-1">Google Refresh Token</label>
                                    <input type="password" form="settingsForm" name="google_refresh_token" id="google_refresh_token" value="{{ $googleRefreshToken ?? '' }}" placeholder="Obtido automaticamente ao Conectar Conta" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs font-mono text-gray-800 focus:ring-2 focus:ring-indigo-500 outline-none">
                                </div>
                            </div>

                            <p class="text-xs text-gray-400 mt-4 leading-relaxed">
                                O assistente utilizará esta conta organizadora do Google para gerar automaticamente as reuniões no Google Meet e enviar os convites aos clientes e agentes humanos alocados.
                            </p>
                        </div>
                        <div class="flex justify-end p-4 border-t border-gray-100 shrink-0">
                            <button type="button" @click="saveSettings()" :disabled="saving" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition text-sm flex items-center gap-2">
                                <svg x-show="!saving" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                <span x-show="saving" class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                                <span x-text="saving ? 'Salvando...' : 'Salvar'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- MODAL CONTROLE DE ANEXOS -->
                <div x-show="attachmentsModalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                    <div @click.away="if (!$store.alertDialog.visible && !$store.confirmDialog.visible) attachmentsModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-3xl w-full max-h-[85vh] flex flex-col relative border border-slate-200">
                        <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M18.375 12.739l-7.693 7.693a4.5 4.5 0 01-6.364-6.364l10.94-10.94A3 3 0 1119.5 7.372L8.552 18.32m.009-.01l-.01.01m5.699-9.941l-7.81 7.81a1.5 1.5 0 002.112 2.13" /></svg>
                                Controle de Anexos
                            </h3>
                            <button type="button" @click="confirmCloseModal('attachmentsModalOpen', 'attachmentsModalBody', 'snapAttachments', 'attachments')" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                        <div id="attachmentsModalBody" class="flex-1 min-h-0 overflow-auto p-5">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                <div class="md:col-span-1 md:border-r border-gray-100 md:pr-4">
                                    <label class="block text-xs font-semibold text-gray-700 mb-2">Tamanho Máximo por Anexo</label>
                                    <select form="settingsForm" name="max_file_size_mb" class="w-full border border-gray-300 rounded-lg p-2.5 text-xs font-medium text-gray-800 focus:ring-2 focus:ring-indigo-500 outline-none shadow-sm cursor-pointer bg-white">
                                        <option value="1" {{ ($maxFileSize ?? '4') == '1' ? 'selected' : '' }}>1 MB</option>
                                        <option value="2" {{ ($maxFileSize ?? '4') == '2' ? 'selected' : '' }}>2 MB</option>
                                        <option value="4" {{ ($maxFileSize ?? '4') == '4' ? 'selected' : '' }}>4 MB</option>
                                        <option value="6" {{ ($maxFileSize ?? '4') == '6' ? 'selected' : '' }}>6 MB</option>
                                        <option value="8" {{ ($maxFileSize ?? '4') == '8' ? 'selected' : '' }}>8 MB</option>
                                    </select>
                                    <p class="text-[10px] text-gray-400 mt-2 leading-relaxed">
                                        Arquivos maiores que o limite selecionado serão recusados automaticamente.
                                    </p>
                                </div>

                                <div class="md:col-span-3">
                                    <label class="block text-xs font-semibold text-gray-700 mb-3">Extensões Permitidas (Recebimento / Envio)</label>

                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                                        <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                            <h4 class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2 border-b border-gray-200 pb-1">Imagens</h4>
                                            <div class="space-y-1.5">
                                                @foreach(['jpg', 'jpeg', 'png', 'webp'] as $ext)
                                                <label class="flex items-center gap-2 text-xs text-gray-700 cursor-pointer hover:text-indigo-600 transition">
                                                    <input type="checkbox" form="settingsForm" name="allowed_extensions[]" value="{{ $ext }}" {{ in_array($ext, $allowedExtensions ?? []) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-3.5 h-3.5 cursor-pointer">
                                                    <span class="font-medium uppercase">{{ $ext }}</span>
                                                </label>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                            <h4 class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2 border-b border-gray-200 pb-1">Documentos</h4>
                                            <div class="space-y-1.5">
                                                @foreach(['pdf', 'doc', 'docx', 'txt'] as $ext)
                                                <label class="flex items-center gap-2 text-xs text-gray-700 cursor-pointer hover:text-indigo-600 transition">
                                                    <input type="checkbox" form="settingsForm" name="allowed_extensions[]" value="{{ $ext }}" {{ in_array($ext, $allowedExtensions ?? []) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-3.5 h-3.5 cursor-pointer">
                                                    <span class="font-medium uppercase">{{ $ext }}</span>
                                                </label>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                            <h4 class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2 border-b border-gray-200 pb-1">Planilhas</h4>
                                            <div class="space-y-1.5">
                                                @foreach(['xls', 'xlsx', 'csv'] as $ext)
                                                <label class="flex items-center gap-2 text-xs text-gray-700 cursor-pointer hover:text-indigo-600 transition">
                                                    <input type="checkbox" form="settingsForm" name="allowed_extensions[]" value="{{ $ext }}" {{ in_array($ext, $allowedExtensions ?? []) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-3.5 h-3.5 cursor-pointer">
                                                    <span class="font-medium uppercase">{{ $ext }}</span>
                                                </label>
                                                @endforeach
                                            </div>
                                        </div>

                                        <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                                            <h4 class="text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-2 border-b border-gray-200 pb-1">Áudio / Vídeo</h4>
                                            <div class="space-y-1.5">
                                                @foreach(['mp3', 'ogg', 'wav', 'mp4'] as $ext)
                                                <label class="flex items-center gap-2 text-xs text-gray-700 cursor-pointer hover:text-indigo-600 transition">
                                                    <input type="checkbox" form="settingsForm" name="allowed_extensions[]" value="{{ $ext }}" {{ in_array($ext, $allowedExtensions ?? []) ? 'checked' : '' }} class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 w-3.5 h-3.5 cursor-pointer">
                                                    <span class="font-medium uppercase">{{ $ext }}</span>
                                                </label>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end p-4 border-t border-gray-100 shrink-0">
                            <button type="button" @click="saveSettings()" :disabled="saving" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition text-sm flex items-center gap-2">
                                <svg x-show="!saving" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                <span x-show="saving" class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                                <span x-text="saving ? 'Salvando...' : 'Salvar'"></span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- MODAL CHAT -->
                <div x-show="chatModalOpen" x-cloak x-transition class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
                    <div @click.away="if (!$store.alertDialog.visible && !$store.confirmDialog.visible) chatModalOpen = false" class="bg-white rounded-xl shadow-2xl max-w-lg w-full max-h-[85vh] flex flex-col relative border border-slate-200">
                        <div class="flex items-center justify-between p-5 border-b border-gray-100 shrink-0">
                            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" /></svg>
                                Chat
                            </h3>
                            <button type="button" @click="confirmCloseModal('chatModalOpen', 'chatModalBody', 'snapChat', 'chat')" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                            </button>
                        </div>
                        <div id="chatModalBody" class="flex-1 min-h-0 overflow-auto p-5 space-y-3">
                            <label class="block text-xs font-semibold text-gray-700">Avatar do Chat</label>
                            <p class="text-xs text-gray-400 leading-relaxed">Aparece ao lado do nome do assistente no widget de chat do site (e, futuramente, no plugin de WordPress).</p>
                            <div class="flex items-center gap-4 mt-2">
                                <div class="w-16 h-16 rounded-full border border-gray-200 bg-gray-50 flex items-center justify-center overflow-hidden shrink-0">
                                    <img id="chatAvatarPreviewImg" src="{{ $chatAvatarUrl ?? '' }}" class="w-full h-full object-cover {{ $chatAvatarUrl ? '' : 'hidden' }}">
                                    <svg id="chatAvatarPlaceholder" class="w-8 h-8 text-gray-300 {{ $chatAvatarUrl ? 'hidden' : '' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                                </div>
                                <div class="flex flex-col gap-2">
                                    <label class="cursor-pointer bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold px-3 py-2 rounded-lg transition inline-flex items-center gap-1.5 w-fit">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0l-3.75 3.75M12 9.75l3.75 3.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        Escolher imagem
                                        <input type="file" id="chat_avatar_input" form="settingsForm" name="chat_avatar" accept="image/*" class="hidden" @change="previewChatAvatar($event.target)">
                                    </label>
                                    <button type="button" @click="removeChatAvatar()" class="text-xs font-semibold text-red-500 hover:text-red-700 transition w-fit text-left">Remover avatar</button>
                                </div>
                            </div>
                            <input type="hidden" form="settingsForm" name="remove_chat_avatar" :value="chatAvatarRemoved ? '1' : '0'">
                            <p class="text-[10px] text-gray-400 mt-1">PNG, JPG ou WEBP, até 2 MB. Recomendado: imagem quadrada.</p>
                        </div>
                        <div class="flex justify-end p-4 border-t border-gray-100 shrink-0">
                            <button type="button" @click="saveSettings()" :disabled="saving" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-lg shadow-md transition text-sm flex items-center gap-2">
                                <svg x-show="!saving" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                <span x-show="saving" class="inline-block animate-spin rounded-full h-4 w-4 border-2 border-white border-t-transparent"></span>
                                <span x-text="saving ? 'Salvando...' : 'Salvar'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
@endsection
