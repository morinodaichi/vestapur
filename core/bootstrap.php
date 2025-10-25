<?php
// core/bootstrap.php

// Inclui o arquivo .env.php para carregar as configurações
require_once __DIR__ . "/../.env.php";

// Inicia a sessão de forma segura, se ainda não estiver ativa.
// Essencial para o funcionamento do login e do auth_guard.
if (session_status() === PHP_SESSION_NONE) {
    // Adiciona flags de segurança para a sessão
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => $_SERVER['HTTP_HOST'],
        'secure' => isset($_SERVER['HTTPS']), // True se estiver em HTTPS
        'httponly' => true, // Impede acesso ao cookie via JavaScript
        'samesite' => 'Lax'
    ]);
    session_start();
}

// ==========================================================
// A CORREÇÃO ESTÁ AQUI:
// Esta linha foi descomentada para carregar a conexão do banco.
// ==========================================================
require_once __DIR__ . '/db_connect.php';

// Inclui o arquivo de funções gerais
require_once __DIR__ . 
'/functions.php';

// Inclui o arquivo de internacionalização (se necessário)
// require_once __DIR__ . '/i18n.php';

// Inclui o guarda de autenticação (deve vir depois de db_connect e functions)
// O auth_guard será incluído manualmente nas páginas protegidas

// Carrega as bibliotecas do Firebase/Google (se necessário)
// Certifique-se de que estes arquivos existam ou comente se não forem usados
// require_once __DIR__ . '/../libs/JWT.php';
// require_once __DIR__ . '/../libs/Key.php';
// require_once __DIR__ . '/../libs/ExpiredException.php';
// require_once __DIR__ . '/../libs/BeforeValidException.php';
// require_once __DIR__ . '/../libs/SignatureInvalidException.php';

?>