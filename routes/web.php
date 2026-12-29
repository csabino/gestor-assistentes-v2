<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\OmniController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\EnvironmentController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\AutomationController;
use App\Http\Controllers\TesterController;
use App\Http\Controllers\BroadcastingController;
use App\Http\Controllers\OmniResumptionController;
use App\Http\Controllers\VoiceCallController;

// Webhook do WhatsApp: chamado pelo provedor externo (Evolution/UazAPI), sem sessão de navegador.
// A UazAPI (uazapiGO) acrescenta um sufixo com o tipo de evento na URL configurada
// (ex: /webhook/whatsapp/1/messages/text, /webhook/whatsapp/1/connection/update),
// por isso a rota aceita qualquer coisa depois do {id}.
Route::match(['get', 'post', 'patch', 'put', 'delete'], '/webhook/whatsapp/{id}/{path?}', [AssistantController::class, 'webhook'])
    ->where('path', '.*')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Webhook único da API oficial da Meta: diferente da UazAPI, a Meta manda TODOS os números de
// TODOS os clientes do App numa única URL (configurada uma vez no painel da Meta) - o assistente
// certo é resolvido dentro do controller via phone_number_id do próprio payload, não pela URL.
Route::match(['get', 'post'], '/webhook/whatsapp-meta', [AssistantController::class, 'webhookMeta'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Disparo da automação de retomada de atendimento: como esta implantação (EasyPanel/Nixpacks) não
// roda nenhum cron/scheduler, essa rota é chamada de fora por um serviço gratuito de agendamento de
// URL (ex: cron-job.org) a cada 5 minutos. Protegida por um segredo na própria URL (não por sessão de
// login, já que quem chama é um serviço externo) - configure AUTOMATION_CRON_SECRET no .env.
Route::get('/cron/automation-followups/{secret}', function (string $secret) {
    $expected = env('AUTOMATION_CRON_SECRET', '');
    if (empty($expected) || !hash_equals($expected, $secret)) {
        abort(404);
    }
    app(AssistantController::class)->processFollowupAutomations();
    return response()->json(['status' => 'ok']);
})->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Watchdog do módulo Testador: mesmo padrão da rota acima (serviço externo de cron, protegida por
// segredo na URL) - marca como erro um teste que ficou "running" sem resposta do alvo por tempo
// demais, já que este app não tem fila/worker capaz de notar isso sozinho. Configure
// TEST_HARNESS_CRON_SECRET no .env e aponte um serviço de cron externo pra esta URL.
Route::get('/cron/test-runs-watchdog/{secret}', function (string $secret) {
    $expected = env('TEST_HARNESS_CRON_SECRET', '');
    if (empty($expected) || !hash_equals($expected, $secret)) {
        abort(404);
    }
    $swept = app(\App\Services\TestHarnessService::class)->sweepStaleRuns();
    return response()->json(['status' => 'ok', 'swept' => $swept]);
})->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Disparo das campanhas do módulo Broadcasting: mesmo padrão das duas rotas de cron acima (serviço
// externo chamando a cada poucos minutos, protegida por segredo na URL) - cada hit drena um lote
// pequeno de cada campanha ativa, já que este app não tem fila/worker. Configure
// BROADCASTING_CRON_SECRET no .env e aponte um serviço de cron externo pra esta URL.
Route::get('/cron/broadcasting-dispatch/{secret}', function (string $secret) {
    $expected = env('BROADCASTING_CRON_SECRET', '');
    if (empty($expected) || !hash_equals($expected, $secret)) {
        abort(404);
    }
    $result = app(\App\Services\BroadcastDispatchService::class)
        ->processDueCampaigns(app(\App\Http\Controllers\BroadcastingController::class));
    return response()->json(['status' => 'ok', 'result' => $result]);
})->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Retomada de atendimento via Omni: mesmo padrão das rotas de cron acima (serviço externo chamando
// a cada poucos minutos, protegida por segredo na URL) - cada hit consulta o estado dos tickets no
// script remoto do Omni/OsTicket (fora deste servidor, mantido pelo cliente) e decide e manda as
// mensagens de retomada daqui mesmo. Configure OMNI_RESUMPTION_CRON_SECRET no .env.
Route::get('/cron/omni-resumption/{secret}', function (string $secret) {
    $expected = env('OMNI_RESUMPTION_CRON_SECRET', '');
    if (empty($expected) || !hash_equals($expected, $secret)) {
        abort(404);
    }
    app(AssistantController::class)->processOmniResumptions(app(\App\Services\OmniResumptionService::class));
    return response()->json(['status' => 'ok']);
})->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Encaminhamento para o sistema Omni: endpoint público chamado por integração externa.
Route::post('/omni/send', [OmniController::class, 'forwardToOmni'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class]);

// Widget de chat de teste: página pública compartilhável (link "Abrir chat"/"Copiar link"), sem login.
Route::get('/chat/{id}', [AssistantController::class, 'showChatWidget']);
Route::post('/chat/{id}/send', [AssistantController::class, 'chatWidgetSend']);
Route::get('/chat/{id}/history', [AssistantController::class, 'chatWidgetHistory']);
Route::post('/chat/{id}/transcribe', [AssistantController::class, 'chatWidgetTranscribe']);

// Arquivos públicos (logotipo, fundo do login, anexos enviados a contatos externos via WhatsApp/Google Calendar), sem login.
Route::get('/files/{path}', [AssistantController::class, 'servePublicFileRoute'])->where('path', '.*');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::match(['get', 'post', 'patch', 'put', 'delete'], '/', function (\Illuminate\Http\Request $request) {
        // Servir arquivos públicos (avatares etc.) independe do papel do usuário.
        if ($request->has('view_file')) {
            return app(AssistantController::class)->index($request);
        }

        // Gestor e Agente só têm acesso ao módulo de calendário, qualquer que seja a view pedida.
        if (!$request->user()->isAdmin()) {
            return app(CalendarController::class)->handle($request);
        }

        if ($request->input('view') === 'equipe') return app(AgentController::class)->handle($request);
        if ($request->input('view') === 'agenda') return app(CalendarController::class)->handle($request);
        if ($request->input('view') === 'settings') return app(SettingController::class)->handle($request);
        if ($request->input('view') === 'surveys') return app(SurveyController::class)->handle($request);
        if ($request->input('view') === 'automation') return app(AutomationController::class)->handle($request);
        if ($request->input('view') === 'tester') return app(TesterController::class)->handle($request);
        if ($request->input('view') === 'broadcasting') return app(BroadcastingController::class)->handle($request);
        if ($request->input('view') === 'omni-resumption') return app(OmniResumptionController::class)->handle($request);
        if ($request->input('view') === 'voice-calling') return app(VoiceCallController::class)->handle($request);

        return app(AssistantController::class)->index($request);
    });

    Route::post('/profile', [ProfileController::class, 'update']);
    Route::post('/theme', [ThemeController::class, 'update']);

    Route::middleware('admin')->group(function () {
        Route::get('/settings/users', [UserController::class, 'index']);
        Route::post('/settings/users', [UserController::class, 'store']);
        Route::put('/settings/users/{user}', [UserController::class, 'update']);
        Route::delete('/settings/users/{user}', [UserController::class, 'destroy']);

        Route::get('/settings/environment', [EnvironmentController::class, 'index']);
        Route::post('/settings/environment', [EnvironmentController::class, 'update']);

        Route::patch('/assistants/{id}/rename', [AssistantController::class, 'rename']);
        Route::post('/assistants/{id}/clear-context', [AssistantController::class, 'clearContext']);
    });
});
