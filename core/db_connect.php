<?php
// ==========================================================================
// VERSALLES RPG - NÚCLEO DE CONEXÃO COM O BANCO DE DADOS (v2)
// FILOSOFIA: "SEGURO, ROBUSTO, CONFIÁVEL"
// ==========================================================================
// Este é um dos arquivos mais críticos do sistema. Ele estabelece uma
// conexão segura com o banco de dados e disponibiliza o objeto de
// conexão ($pdo) para o resto da aplicação.
// ==========================================================================


// --- 1. CREDENCIAIS DO BANCO DE DADOS ---
// As credenciais são carregadas do arquivo .env.php através do bootstrap.php
// Certifique-se de que as constantes DB_HOST, DB_NAME, DB_USER, DB_PASS estejam definidas.

// Define o charset, se ainda não estiver definido
if (!defined('DB_CHARSET')) {
    define('DB_CHARSET', 'utf8mb4'); // O padrão moderno, suporta todos os caracteres (incluindo emojis)
}


// --- 2. CONFIGURAÇÃO DA CONEXÃO (DSN & OPÇÕES) ---

// O DSN (Data Source Name) informa ao PDO qual driver usar e como se conectar.
$dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;

// Opções de configuração do PDO para uma conexão otimizada e segura.
$options = [
    // Lança exceções em caso de erro, permitindo que nosso bloco try/catch as capture.
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

    // Retorna os resultados do banco como arrays associativos (ex: $row['username']).
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

    // Força o uso de "prepared statements" nativos do MySQL, a forma mais segura.
    PDO::ATTR_EMULATE_PREPARES   => false,
];


// --- 3. ESTABELECENDO A CONEXÃO ---

try {
    // Tenta criar a instância do objeto PDO. Se bem-sucedido, a variável $pdo
    // estará disponível para qualquer script que inclua este arquivo.
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (\PDOException $e) {
    // Se a conexão falhar, o script é interrompido de forma segura.
    // Em um ambiente de produção real, o ideal é logar este erro em um arquivo,
    // em vez de exibi-lo.
    // Ex: error_log("Erro de conexão com o DB: " . $e->getMessage());

    // Mostra uma mensagem genérica e amigável para o usuário.
    // NUNCA exiba o erro real ($e->getMessage()) para o usuário final.
    http_response_code(503); // Service Unavailable
    die("O universo de Versalles está temporariamente indisponível. Tente novamente mais tarde.");
}
