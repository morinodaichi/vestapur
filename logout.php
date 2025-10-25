<?php
// ==========================================================================
// VERSALLES RPG - PONTO FINAL DA SESSÃO (v2)
// FILOSOFIA: "ENCERRAMENTO LIMPO E SEGURO"
// ==========================================================================
// Este script é o ponto final da jornada do usuário.
// Sua única missão é destruir a sessão do servidor e garantir
// um retorno seguro ao portal de entrada.
// ==========================================================================


// --- 1. CARREGAMENTO DO NÚCLEO ---
// Carrega as funções de sessão.
// A nossa 'core/functions.php' já lida com o session_start() de forma segura.
require_once __DIR__ . '/core/functions.php';


// --- 2. DESTRUIÇÃO DA SESSÃO PHP ---

// Remove todas as variáveis da sessão (ex: $_SESSION['user_id']).
$_SESSION = [];

// Destrói o cookie de sessão no navegador do usuário.
// Isso força o navegador a "esquecer" que tinha uma sessão.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finalmente, destrói a sessão no servidor.
session_destroy();


// --- 3. REDIRECIONAMENTO ---
// Envia o usuário de volta ao portal de entrada (index.php).
// A nossa função redirect() já inclui um exit() para parar o script.
redirect('index.php');