<?php
// ==========================================================================
// VERSALLES RPG - GUARDIÃO DE AUTENTICAÇÃO (v2)
// FILOSOFIA: "ACESSO RESTRITO, SEGURANÇA MÁXIMA"
// ==========================================================================
// ESTE ARQUIVO É UMA SENTINELA.
//
// Incluído no topo de toda página que exige login, sua única missão é
// validar a sessão do usuário. A falha na validação resulta em um
// redirecionamento imediato para a página de login, encerrando o script
// para prevenir qualquer vazamento de dados ou acesso indevido.
// ==========================================================================


// Inclui a nossa biblioteca de funções, que já cuida de iniciar a sessão
// de forma segura. Usamos `require_once` para garantir que ele seja
// carregado apenas uma vez, mesmo que múltiplos arquivos o chamem.
require_once __DIR__ . '/functions.php';


// A verificação de ouro: a função isUserLoggedIn() existe?
// (Esta função está dentro de functions.php e checa a existência de $_SESSION['user_id'])
if (!is_logged_in()) {
    
    // Se o usuário NÃO está logado:
    
    // 1. Redireciona para o portal de entrada (index.php).
    // Usamos a função redirect() para garantir que o script pare após o redirecionamento.
    redirect('index.php');
    
    // A função redirect() já contém um exit(), então a execução do
    // script que incluiu este guardião é interrompida aqui. Missão cumprida.
}

// Se o script continuar após esta verificação, o guardião considerou
// o usuário autenticado e permitiu a passagem. A página pode ser renderizada.