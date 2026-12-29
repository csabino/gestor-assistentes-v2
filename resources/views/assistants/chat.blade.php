<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - {{ $assistant->name }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <style>
        .chat-content p { margin-bottom: 0.5rem; }
        .chat-content p:last-child { margin-bottom: 0; }
        .chat-content ul { list-style-type: disc; margin-left: 1.25rem; margin-bottom: 0.5rem; }
        .chat-content ol { list-style-type: decimal; margin-left: 1.25rem; margin-bottom: 0.5rem; }
        .chat-content li { margin-bottom: 0.25rem; }
        .chat-content strong { font-weight: 700; color: #0f172a; }
        .chat-content a { color: #4f46e5; text-decoration: underline; font-weight: 600; word-break: break-all; }
        .menu-chip { transition: background-color .15s, border-color .15s; }
        .menu-chip:hover { background-color: #eef2ff; border-color: #a5b4fc; }
    </style>
</head>
@php
    $chatBranding = \App\Models\Setting::branding();
    $chatBgImage = $chatBranding['login_bg_url']
        ? "linear-gradient(rgba(15,23,42,.45), rgba(15,23,42,.45)), url('" . $chatBranding['login_bg_url'] . "')"
        : 'linear-gradient(135deg, #4338ca, #4f46e5 50%, #6366f1)';
@endphp
<body class="h-full flex items-center justify-center p-0 sm:p-6 bg-cover bg-center" style="background-image: {{ $chatBgImage }};">
    <div id="chat-widget-box" class="bg-gray-100 text-slate-800 w-full h-full sm:h-[85vh] sm:max-h-[720px] sm:max-w-[540px] flex flex-col overflow-hidden sm:rounded-2xl shadow-2xl">
    <!-- HEADER FIXO -->
    <header class="shrink-0 p-4 bg-white border-b border-gray-200 shadow-sm flex justify-between items-center z-10 gap-2">
        <div class="flex items-center gap-2.5 min-w-0">
            @if($chatAvatarUrl ?? null)
                <img src="{{ $chatAvatarUrl }}" alt="" class="w-11 h-11 rounded-full object-cover shrink-0 border border-gray-200">
            @else
                <span class="w-11 h-11 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z" /></svg>
                </span>
            @endif
            <h1 class="text-base font-bold text-indigo-600 truncate">Fale com {{ $assistant->name }}</h1>
        </div>
        <a href="/" id="back-to-panel-link" class="px-3 py-1.5 bg-gray-200 hover:bg-gray-300 rounded-lg text-xs font-medium transition text-gray-700 shrink-0">Voltar ao Painel</a>
        <button type="button" id="close-popup-btn" title="Fechar" class="hidden text-gray-400 hover:text-gray-700 p-1.5 rounded-lg hover:bg-gray-100 transition shrink-0">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
    </header>

    <!-- MIOLO COM SCROLL -->
    <main id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4 w-full"></main>

    <!-- FOOTER FIXO -->
    <footer class="shrink-0 p-4 bg-white border-t border-gray-200 z-10">
        <form id="chat-form" class="flex gap-2">
            <input type="text" id="chat-input" placeholder="Digite sua mensagem..." required
                class="flex-1 bg-gray-50 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-slate-800 disabled:bg-gray-100 disabled:text-gray-400">
            <button type="button" id="mic-btn" title="Falar em vez de digitar"
                class="bg-gray-200 hover:bg-gray-300 text-gray-700 w-11 h-11 flex items-center justify-center rounded-lg transition shrink-0 disabled:opacity-60">
                <svg id="mic-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                </svg>
                <span id="recording-indicator" class="hidden relative flex h-3 w-3">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-3 w-3 bg-red-600"></span>
                </span>
            </button>
            <button type="submit" id="send-btn"
                class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold transition">Enviar</button>
        </form>
    </footer>
    </div>

    <script>
        // Dentro do modal de prévia do painel (iframe), esconde o link "Voltar ao Painel"
        // (ele não faz sentido navegando dentro de um quadradinho pequeno) e faz o chat
        // preencher o iframe todo (que agora pode ser redimensionado pelo admin), em vez de
        // ficar limitado ao tamanho pensado pra quando alguém abre o link direto no navegador.
        if (window.top !== window.self) {
            document.getElementById('back-to-panel-link')?.remove();
            document.body.classList.remove('sm:p-6');
            document.body.style.padding = '0';
            const widgetBox = document.getElementById('chat-widget-box');
            widgetBox.style.width = '100%';
            widgetBox.style.height = '100%';
            widgetBox.style.maxWidth = 'none';
            widgetBox.style.maxHeight = 'none';
            widgetBox.style.borderRadius = '0';

            const closeBtn = document.getElementById('close-popup-btn');
            closeBtn.classList.remove('hidden');
            closeBtn.addEventListener('click', function() {
                try { window.parent.closeChatPopup(); } catch (e) {}
            });
        }

        const assistantId = "{{ $assistant->id }}";
        const chatMessages = document.getElementById('chat-messages');
        const chatForm = document.getElementById('chat-form');
        const chatInput = document.getElementById('chat-input');
        const sendBtn = document.getElementById('send-btn');
        const micBtn = document.getElementById('mic-btn');
        const micIcon = document.getElementById('mic-icon');
        const recordingIndicator = document.getElementById('recording-indicator');

        marked.setOptions({ gfm: true, breaks: true });

        // Identidade anônima do visitante - guardada em sessionStorage (não localStorage) de
        // proposito: sobrevive a um F5 na mesma aba, mas some ao fechar a aba/janela - assim a
        // conversa recomeca do zero sozinha na proxima vez, sem precisar de palavra-chave nem de
        // um conceito de "chamado" pra encerrar.
        function getVisitorId() {
            let id = sessionStorage.getItem('chat_visitor_id');
            if (!id) {
                id = (crypto.randomUUID ? crypto.randomUUID() : (Date.now() + '-' + Math.random().toString(36).slice(2)));
                sessionStorage.setItem('chat_visitor_id', id);
            }
            return id;
        }
        const visitorId = getVisitorId();

        function appendMessage(role, text) {
            const wrapper = document.createElement('div');
            wrapper.className = role === 'user' ? 'flex justify-end' : 'flex justify-start';

            const bubble = document.createElement('div');
            bubble.className = role === 'user'
                ? 'bg-indigo-600 text-white p-3 rounded-lg max-w-[80%] shadow-sm'
                : 'bg-white text-slate-700 p-3 rounded-lg max-w-[80%] border border-gray-200 shadow-sm chat-content';

            if (role === 'assistant') {
                bubble.innerHTML = marked.parse(text);
            } else {
                bubble.innerText = text;
            }

            wrapper.appendChild(bubble);
            chatMessages.appendChild(wrapper);
            chatMessages.scrollTop = chatMessages.scrollHeight;
            return wrapper;
        }

        function appendMenu(options) {
            if (!options || !options.length) return;
            const wrapper = document.createElement('div');
            wrapper.className = 'flex flex-wrap gap-2 justify-start';

            options.forEach(opt => {
                const chip = document.createElement('button');
                chip.type = 'button';
                chip.className = 'menu-chip text-left bg-white border border-gray-300 rounded-lg px-3 py-2 text-xs max-w-[90%]';
                chip.innerHTML = `<span class="font-bold text-slate-800 block">${opt.title}</span>` +
                    (opt.description ? `<span class="text-slate-500 block mt-0.5">${opt.description}</span>` : '');
                chip.addEventListener('click', () => sendMessage(opt.title));
                wrapper.appendChild(chip);
            });

            chatMessages.appendChild(wrapper);
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        async function sendMessage(messageText) {
            if (!messageText) return;

            appendMessage('user', messageText);
            chatInput.value = '';
            chatInput.disabled = true;
            sendBtn.disabled = true;

            try {
                const response = await fetch(`/chat/${assistantId}/send`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ message: messageText, visitor_id: visitorId })
                });

                const rawText = await response.text();
                let data;
                try {
                    data = JSON.parse(rawText);
                } catch (e) {
                    throw new Error(`Resposta inválida do servidor (HTTP ${response.status})`);
                }

                if (!response.ok) {
                    throw new Error(data.reply || data.message || `Erro HTTP ${response.status}`);
                }

                appendMessage('assistant', data.reply || 'Sem resposta da IA.');
                appendMenu(data.menu);
            } catch (error) {
                appendMessage('assistant', `⚠️ Erro: ${error.message}`);
            } finally {
                chatInput.disabled = false;
                sendBtn.disabled = false;
                chatInput.focus();
            }
        }

        chatForm.addEventListener('submit', function(e) {
            e.preventDefault();

            if (mediaRecorder && mediaRecorder.state === 'recording') {
                mediaRecorder.stop();
                return;
            }

            const messageText = chatInput.value.trim();
            if (messageText) sendMessage(messageText);
        });

        // Hidrata o chat com o histórico já salvo desse visitante (senão, recarregar a página
        // pareceria "esquecer" a conversa, mesmo o servidor já lembrando dela).
        (async function loadHistory() {
            try {
                const res = await fetch(`/chat/${assistantId}/history?visitor_id=${encodeURIComponent(visitorId)}`);
                const data = await res.json();
                if (data.messages && data.messages.length) {
                    data.messages.forEach(m => appendMessage(m.role === 'user' ? 'user' : 'assistant', m.content));
                    return;
                }
            } catch (e) {}

            appendMessage('assistant', `Olá! 😊\nSeja muito bem-vindo(a)!\nSou {{ $assistant->name }}, Assistente Virtual.\nComo posso ajudar você hoje?`);
        })();

        // Microfone: grava um áudio curto, manda pro servidor transcrever (Whisper), e envia o
        // texto resultante pelo fluxo normal de mensagem - como se tivesse sido digitado. Enquanto
        // grava, o botão do microfone vira só um indicador (não é mais clicável) e quem para a
        // gravação e manda é o próprio botão "Enviar" - fica mais intuitivo que clicar de novo no
        // mesmo ícone de microfone.
        let mediaRecorder = null;
        let audioChunks = [];

        function setRecordingUi(isRecording) {
            micIcon.classList.toggle('hidden', isRecording);
            recordingIndicator.classList.toggle('hidden', !isRecording);
            micBtn.disabled = isRecording;
            chatInput.disabled = isRecording;
            chatInput.placeholder = isRecording ? 'Gravando áudio... toque em Enviar para finalizar' : 'Digite sua mensagem...';
        }

        micBtn.addEventListener('click', async function() {
            if (mediaRecorder && mediaRecorder.state === 'recording') return;

            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                audioChunks = [];
                mediaRecorder = new MediaRecorder(stream);

                mediaRecorder.addEventListener('dataavailable', e => audioChunks.push(e.data));
                mediaRecorder.addEventListener('stop', async function() {
                    stream.getTracks().forEach(t => t.stop());
                    setRecordingUi(false);

                    const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
                    const formData = new FormData();
                    formData.append('audio', audioBlob, 'gravacao.webm');

                    try {
                        const res = await fetch(`/chat/${assistantId}/transcribe`, {
                            method: 'POST',
                            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                            body: formData
                        });
                        const data = await res.json();
                        if (data.success && data.text) {
                            sendMessage(data.text);
                        } else {
                            appendMessage('assistant', `⚠️ ${data.message || 'Não foi possível transcrever o áudio.'}`);
                        }
                    } catch (e) {
                        appendMessage('assistant', '⚠️ Erro de conexão ao transcrever o áudio.');
                    }
                });

                mediaRecorder.start();
                setRecordingUi(true);
            } catch (e) {
                appendMessage('assistant', '⚠️ Não foi possível acessar o microfone. Verifique a permissão do navegador.');
            }
        });
    </script>
</body>
</html>
