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
        #mic-btn.recording { background-color: #dc2626; }
        #mic-btn.recording:hover { background-color: #b91c1c; }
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
    <header class="shrink-0 p-4 bg-white border-b border-gray-200 shadow-sm flex justify-between items-center z-10">
        <h1 class="text-base font-bold text-indigo-600 truncate">Chat com {{ $assistant->name }}</h1>
        <a href="/" id="back-to-panel-link" class="px-3 py-1.5 bg-gray-200 hover:bg-gray-300 rounded-lg text-xs font-medium transition text-gray-700 shrink-0">Voltar ao Painel</a>
    </header>

    <!-- MIOLO COM SCROLL -->
    <main id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-4 w-full"></main>

    <!-- FOOTER FIXO -->
    <footer class="shrink-0 p-4 bg-white border-t border-gray-200 z-10">
        <form id="chat-form" class="flex gap-2">
            <input type="text" id="chat-input" placeholder="Digite sua mensagem..." required
                class="flex-1 bg-gray-50 border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 text-slate-800">
            <button type="button" id="mic-btn" title="Falar em vez de digitar"
                class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-lg transition shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="w-5 h-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z" />
                </svg>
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
            widgetBox.style.maxWidth = 'none';
            widgetBox.style.maxHeight = 'none';
            widgetBox.style.borderRadius = '0';
        }

        const assistantId = "{{ $assistant->id }}";
        const chatMessages = document.getElementById('chat-messages');
        const chatForm = document.getElementById('chat-form');
        const chatInput = document.getElementById('chat-input');
        const sendBtn = document.getElementById('send-btn');
        const micBtn = document.getElementById('mic-btn');

        marked.setOptions({ gfm: true, breaks: true });

        // Identidade anônima do visitante - gerada uma vez, guardada no navegador. É isso que
        // permite o histórico/agendamento/registro no Omni persistirem entre recarregamentos.
        function getVisitorId() {
            let id = localStorage.getItem('chat_visitor_id');
            if (!id) {
                id = (crypto.randomUUID ? crypto.randomUUID() : (Date.now() + '-' + Math.random().toString(36).slice(2)));
                localStorage.setItem('chat_visitor_id', id);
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
        // texto resultante pelo fluxo normal de mensagem - como se tivesse sido digitado.
        let mediaRecorder = null;
        let audioChunks = [];

        micBtn.addEventListener('click', async function() {
            if (mediaRecorder && mediaRecorder.state === 'recording') {
                mediaRecorder.stop();
                return;
            }

            try {
                const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                audioChunks = [];
                mediaRecorder = new MediaRecorder(stream);

                mediaRecorder.addEventListener('dataavailable', e => audioChunks.push(e.data));
                mediaRecorder.addEventListener('stop', async function() {
                    stream.getTracks().forEach(t => t.stop());
                    micBtn.classList.remove('recording');
                    micBtn.disabled = true;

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
                    } finally {
                        micBtn.disabled = false;
                    }
                });

                mediaRecorder.start();
                micBtn.classList.add('recording');
            } catch (e) {
                appendMessage('assistant', '⚠️ Não foi possível acessar o microfone. Verifique a permissão do navegador.');
            }
        });
    </script>
</body>
</html>
