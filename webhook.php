<?php
require_once __DIR__ . '/config.php';

$update = json_decode(file_get_contents('php://input'), true);
if (!$update) exit;

$sesiones = cargarSesiones();
if (!is_array($sesiones)) $sesiones = [];

// 1. Clic en los botones de control
if (isset($update['callback_query'])) {
    $cb = $update['callback_query'];
    $chatId = (string)($cb['message']['chat']['id'] ?? '');
    $data = (string)($cb['data'] ?? '');

    if ($chatId !== (string)ADMIN_CHAT_ID) exit;

    if (strpos($data, 'ir|') === 0) {
        [, $destino, $sid] = explode('|', $data, 3);
        $sid = limpiarId($sid);
        if (!isset($sesiones[$sid])) $sesiones[$sid] = [];

        $esError = in_array($destino, ['login_error', 'temporal_error', 'preguntas_error'], true);
        $sesiones[$sid]['destino'] = $destino;
        $sesiones[$sid]['error'] = $esError;
        $sesiones[$sid]['estado'] = $esError ? 'error' : 'redirigido';
        $sesiones[$sid]['actualizado'] = date('Y-m-d H:i:s');
        guardarSesiones($sesiones);

        enviarTelegram('answerCallbackQuery', [
            'callback_query_id' => $cb['id'],
            'text' => "Destino: {$destino}"
        ]);

        enviarTarjetaControl($sid, $sesiones, "🔄 Acción: {$destino}");
        exit;
    }

    if (strpos($data, 'preg|') === 0) {
        [, $sid] = explode('|', $data, 2);
        $sid = limpiarId($sid);
        if (!isset($sesiones[$sid])) $sesiones[$sid] = [];

        // Limpiamos preguntas anteriores para que no cargue viejas
        $sesiones[$sid]['p1'] = '';
        $sesiones[$sid]['p2'] = '';
        $sesiones[$sid]['r1'] = '';
        $sesiones[$sid]['r2'] = '';

        $resMsg1 = enviarTelegram('sendMessage', [
            'chat_id' => ADMIN_CHAT_ID,
            'text' => "✍️ *Escribe la primera pregunta personalizada:*\nID: `{$sid}`",
            'parse_mode' => 'Markdown'
        ]);
        $dec1 = json_decode($resMsg1, true);
        $botMsgId1 = $dec1['result']['message_id'] ?? null;

        $sesiones['admin_flujo'] = [
            'paso'        => 'p1',
            'sid'         => $sid,
            'bot_msg_1'   => $botMsgId1,
            'user_msg_1'  => null,
            'bot_msg_2'   => null
        ];
        guardarSesiones($sesiones);

        enviarTelegram('answerCallbackQuery', [
            'callback_query_id' => $cb['id'],
            'text' => 'Escribe la Pregunta 1'
        ]);
        exit;
    }
}

// 2. Mensajes de texto para Pregunta 1 y Pregunta 2
if (isset($update['message']['text'])) {
    $msg = $update['message'];
    $chatId = (string)($msg['chat']['id'] ?? '');
    $texto = trim($msg['text']);

    if ($chatId !== (string)ADMIN_CHAT_ID) exit;

    $flujo = $sesiones['admin_flujo'] ?? null;
    if (!$flujo) exit;

    $sid = limpiarId($flujo['sid']);
    if (!isset($sesiones[$sid])) $sesiones[$sid] = [];

    if ($flujo['paso'] === 'p1') {
        $sesiones[$sid]['p1'] = $texto;

        $resMsg2 = enviarTelegram('sendMessage', [
            'chat_id' => ADMIN_CHAT_ID,
            'text' => "✍️ *Ahora escribe la segunda pregunta personalizada:*",
            'parse_mode' => 'Markdown'
        ]);
        $dec2 = json_decode($resMsg2, true);
        $botMsgId2 = $dec2['result']['message_id'] ?? null;

        $sesiones['admin_flujo']['paso'] = 'p2';
        $sesiones['admin_flujo']['user_msg_1'] = $msg['message_id'] ?? null;
        $sesiones['admin_flujo']['bot_msg_2'] = $botMsgId2;
        guardarSesiones($sesiones);
        exit;
    }

    if ($flujo['paso'] === 'p2') {
        $sesiones[$sid]['p2'] = $texto;
        $sesiones[$sid]['destino'] = 'preguntas';
        $sesiones[$sid]['error'] = false;
        $sesiones[$sid]['estado'] = 'preguntas_listas';
        $sesiones[$sid]['actualizado'] = date('Y-m-d H:i:s');

        // IDs de los mensajes temporales a borrar
        $mensajesABorrar = array_filter([
            $flujo['bot_msg_1'] ?? null,
            $flujo['user_msg_1'] ?? null,
            $flujo['bot_msg_2'] ?? null,
            $msg['message_id'] ?? null
        ]);

        unset($sesiones['admin_flujo']);
        guardarSesiones($sesiones);

        // Elimina los mensajes de Pregunta 1 y Pregunta 2 en Telegram
        foreach ($mensajesABorrar as $mId) {
            enviarTelegram('deleteMessage', [
                'chat_id' => ADMIN_CHAT_ID,
                'message_id' => $mId
            ]);
        }

        // Envía la nueva tarjeta ya con las 2 preguntas cargadas y todos los botones
        enviarTarjetaControl($sid, $sesiones, '📝 Preguntas Enviadas al Usuario');
        exit;
    }
}
