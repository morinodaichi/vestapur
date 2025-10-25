<?php
// ==========================================================================
// VERSALLES RPG - API: FORJADOR DE AVENTUREIROS (v2)
// FILOSOFIA: "VALIDAÇÃO IMPLACÁVEL, RESPOSTA PRECISA"
// ==========================================================================
// Este endpoint é chamado pelo firebase-auth.js após o sucesso do
// registro no Firebase. Sua missão é validar os dados e criar o
// registro correspondente no banco de dados local.
// ==========================================================================

// --- 1. CARREGAMENTO DO NÚCLEO E CONFIGURAÇÃO ---

// Define o cabeçalho de resposta como JSON, pois é isso que nosso JS espera.
header('Content-Type: application/json');

// Carrega os arquivos essenciais do back-end.
// require_once __DIR__ . '/../core/db_connect.php'; // Removido, pois bootstrap.php já o inclui
require_once __DIR__ . '/../core/bootstrap.php'; // Inclui bootstrap para garantir todas as dependências


// --- 2. VALIDAÇÃO DA REQUISIÇÃO ---

// Apenas o método POST é permitido.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse('error', 'Método de requisição inválido.');
}

// Pega o corpo da requisição (que é um JSON enviado pelo fetch).
$data = json_decode(file_get_contents('php://input'), true);

// Verifica se o JSON foi decodificado corretamente e se os campos essenciais existem.
if (!$data || !isset($data['uid'], $data['username'], $data['email'])) {
    jsonResponse('error', 'Dados ausentes ou malformados.');
}


// --- 3. SANITIZAÇÃO E VALIDAÇÃO DOS DADOS ---

// Sanitiza todas as entradas para prevenir XSS.
$firebase_uid = sanitize($data['uid']);
$username = sanitize($data['username']);
$email = sanitize($data['email']);

// Validação do Nome de Usuário
if (strlen($username) < 3 || strlen($username) > 20) {
    jsonResponse('error', 'O nome de usuário deve ter entre 3 e 20 caracteres.');
}
if (!preg_match('/^[a-zA-Z0-9_]+$/', $username)) {
    jsonResponse('error', 'O nome de usuário pode conter apenas letras, números e underscores (_).');
}

// Validação do Email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse('error', 'O formato do email é inválido.');
}


// --- 4. INTERAÇÃO COM O BANCO DE DADOS ---

try {
    // Passo 4.1: VERIFICAR DUPLICIDADE.
    // Garante que o username ou email já não foram registrados.
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email LIMIT 1");
    $stmt->execute([':username' => $username, ':email' => $email]);
    if ($stmt->fetch()) {
        jsonResponse('error', 'Este nome de usuário ou email já está em uso.');
    }

    // Passo 4.2: INSERIR O NOVO USUÁRIO.
    // Se passamos por todas as validações, é seguro inserir.
    $sql = "INSERT INTO users (firebase_uid, username, email) VALUES (:uid, :username, :email)";
    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':uid' => $firebase_uid,
        ':username' => $username,
        ':email' => $email
    ]);

    // Se a inserção foi bem-sucedida, envia a resposta de sucesso.
    jsonResponse('success', 'Usuário registrado com sucesso no banco de dados.');

} catch (PDOException $e) {
    // Em caso de um erro inesperado do banco de dados.
    // Em produção, logar o erro detalhado para o administrador.
    error_log("API Error (create_user): " . $e->getMessage()); // Ativar log de erros em produção

    // Envia uma mensagem genérica e segura para o usuário.
    jsonResponse('error', 'Ocorreu um erro interno ao tentar registrar a conta. Tente novamente.');
}