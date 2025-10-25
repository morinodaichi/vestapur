<?php
// ==========================================================================
// VERSALLES RPG - API: ATUALIZADOR DE PERFIL (v2)
// FILOSOFIA: "SUA IDENTIDADE, NOSSA FORTALEZA"
// ==========================================================================
// Este endpoint recebe os dados do profile-editor.js, valida CADA
// campo e arquivo, e atualiza o perfil do usuário no banco de dados.
// ==========================================================================


// --- 1. BOOTSTRAP E CONFIGURAÇÃO INICIAL ---

header('Content-Type: application/json');
require_once __DIR__ . '/../core/db_connect.php';
require_once __DIR__ . '/../core/functions.php';


// --- 2. VALIDAÇÃO DE SEGURANÇA E AUTENTICAÇÃO ---

// Apenas o método POST é permitido para este endpoint.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse('error', 'Método de requisição inválido.');
}

// O usuário DEVE estar logado para atualizar seu próprio perfil.
if (!isUserLoggedIn()) {
    http_response_code(401); // Unauthorized
    jsonResponse('error', 'Acesso negado. Você precisa estar logado.');
}

// Pega o ID do usuário diretamente da sessão. NUNCA confie em um ID vindo do formulário.
$userId = $_SESSION['user_id'];


// --- 3. CONSTRUÇÃO DINÂMICA DA QUERY DE ATUALIZAÇÃO ---

// Arrays para construir a query de forma segura e dinâmica.
$updateFields = [];
$params = [];

// Busca os dados atuais do usuário para obter nomes de arquivos antigos para exclusão.
$currentUserData = getUserData($pdo, $userId);


// --- 4. PROCESSAMENTO DOS CAMPOS DE TEXTO ---

// Processa a Biografia (bio)
if (isset($_POST['bio'])) {
    $updateFields[] = 'bio = :bio';
    $params[':bio'] = sanitize($_POST['bio']);
}

// Processa o Clã
if (isset($_POST['clan'])) {
    $allowedClans = ['Triskelion', 'Versalles', 'Targaryen'];
    $clan = sanitize($_POST['clan']);
    if (in_array($clan, $allowedClans)) {
        $updateFields[] = 'clan = :clan';
        $params[':clan'] = $clan;
    }
}

// Processa o Gênero de Jogo
if (isset($_POST['genre'])) {
    // Aqui você pode adicionar uma validação para os gêneros permitidos se desejar.
    $updateFields[] = 'genre = :genre';
    $params[':genre'] = sanitize($_POST['genre']);
}


// --- 5. PROCESSAMENTO SEGURO DOS UPLOADS DE ARQUIVOS ---

$allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

// Mapeia os inputs de arquivo para suas respectivas pastas e colunas no DB.
$fileMappings = [
    'avatar_input' => ['folder' => 'avatars', 'column' => 'avatar_url'],
    'banner_input' => ['folder' => 'profile_banners', 'column' => 'banner_url'],
    'background_input' => ['folder' => 'profile_backgrounds', 'column' => 'background_url'],
];

foreach ($fileMappings as $inputName => $map) {
    if (isset($_FILES[$inputName]) && $_FILES[$inputName]['error'] === UPLOAD_ERR_OK) {
        try {
            // Usa nossa função segura de upload
            $newFilename = handleFileUpload($_FILES[$inputName], $map['folder'], $allowedImageTypes, 5);
            
            // Adiciona o novo arquivo à query de atualização
            $updateFields[] = "{$map['column']} = :{$map['column']}";
            $params[":{$map['column']}"] = $newFilename;

            // **ROTINA DE LIMPEZA**: Deleta o arquivo antigo para não ocupar espaço no servidor.
            $oldFile = $currentUserData[$map['column']];
            if ($oldFile && file_exists(__DIR__ . "/../uploads/{$map['folder']}/" . $oldFile)) {
                unlink(__DIR__ . "/../uploads/{$map['folder']}/" . $oldFile);
            }

        } catch (Exception $e) {
            jsonResponse('error', 'Erro no upload: ' . $e->getMessage());
        }
    }
}


// --- 6. EXECUÇÃO DA QUERY E RESPOSTA FINAL ---

// Se não houver campos para atualizar, informa o usuário.
if (empty($updateFields)) {
    jsonResponse('success', 'Nenhuma alteração detectada para salvar.');
}

try {
    // Monta a string da query SQL a partir dos campos processados.
    $sql = "UPDATE users SET " . implode(', ', $updateFields) . " WHERE id = :id";
    $params[':id'] = $userId; // Adiciona o ID do usuário aos parâmetros.

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    // Responde com sucesso, enviando o username para o JS poder redirecionar.
    jsonResponse('success', 'Perfil atualizado com sucesso!', [
        'username' => $currentUserData['username']
    ]);

} catch (PDOException $e) {
    // Em caso de erro no banco de dados.
    // error_log("API Error (profile_update): " . $e->getMessage());
    jsonResponse('error', 'Ocorreu um erro ao salvar as alterações no banco de dados.');
}