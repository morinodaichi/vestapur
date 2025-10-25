<?php
// ==========================================================================
// VERSALLES RPG - API: FORJADOR DE SESSÃO (v2.1 - Sem Composer)
// ==========================================================================

header('Content-Type: application/json');

// Carrega nosso novo bootstrap, que lida com o .env e outras dependências
require_once __DIR__ . '/../core/bootstrap.php';

// A verificação de token do Firebase sem o SDK completo é complexa e não recomendada para produção sem validação robusta.
// Para este projeto, faremos uma decodificação básica para obter o UID.
// Em um ambiente de produção, a validação completa da assinatura do JWT é essencial e requer bibliotecas como o SDK Admin do Firebase para PHP (via Composer).

$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['idToken'])) {
    jsonResponse('error', 'Token de autenticação não fornecido.');
}

$idTokenString = $data['idToken'];

try {
    // Decodificando o token (sem verificação completa, apenas para obter o UID)
    list($header, $payload, $signature) = explode('.', $idTokenString);
    $decodedPayload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $payload)), true);

    if (!$decodedPayload || !isset($decodedPayload['user_id'])) {
        error_log("Firebase Token Error: Invalid or malformed token payload.");
        throw new Exception("Token inválido ou malformado.");
    }

    $firebase_uid = $decodedPayload['user_id'];

    // Agora que temos o UID, buscamos nosso registro interno no DB
    $user = getUserData($pdo, $firebase_uid, 'firebase_uid');

    if (!$user) {
        error_log("Firebase User Not Found in DB for UID: " . $firebase_uid);
        throw new Exception("Usuário autenticado, mas não encontrado em nosso banco de dados.");
    }

    // TUDO CERTO! Criamos a sessão PHP
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['firebase_uid'] = $user['firebase_uid'];

    jsonResponse('success', 'Sessão criada com sucesso.');

} catch (\Throwable $e) {
    http_response_code(401); // Unauthorized
    error_log("API Error (create_session): " . $e->getMessage());
    jsonResponse('error', 'Sessão inválida ou expirada. Tente novamente.');
}

// O '}' extra que estava aqui foi removido.