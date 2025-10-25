<?php
// ==========================================================================
// VERSALLES RPG - BIBLIOTECA DE FUNÇÕES CENTRAIS (v2)
// FILOSOFIA: "CÓDIGO REUTILIZÁVEL E À PROVA DE BALAS"
// ==========================================================================
// Este arquivo contém a coleção de funções essenciais que alimentam
// todo o back-end do Versalles.
// ==========================================================================


// --- 1. GERENCIAMENTO DE SESSÃO E INICIALIZAÇÃO ---

/**
 * Inicia a sessão de forma segura, se ainda não estiver ativa.
 * Essencial para o funcionamento do login e do auth_guard.
 */



// --- 2. FUNÇÕES DE SEGURANÇA E VALIDAÇÃO ---

/**
 * Sanitiza uma string de entrada para prevenir ataques XSS (Cross-Site Scripting).
 * DEVE ser usada em QUALQUER dado vindo do usuário antes de exibi-lo na tela.
 *
 * @param string|null $data A string de entrada.
 * @return string A string limpa e segura.
 */
function sanitize(?string $data): string {
    if ($data === null) {
        return '';
    }
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Envia uma resposta JSON padronizada para as requisições da API (JavaScript).
 * Encerra a execução do script após o envio.
 *
 * @param string $status 'success' ou 'error'.
 * @param string $message A mensagem a ser enviada.
 * @param array $data Dados adicionais a serem enviados (opcional).
 */
function jsonResponse(string $status, string $message, array $data = []): void {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => $status,
        'message' => $message,
        'data' => $data
    ]);
    exit();
}


// --- 3. FUNÇÕES DE NAVEGAÇÃO E USUÁRIO ---

/**
 * Redireciona o usuário para uma URL e encerra o script.
 *
 * @param string $url A URL de destino.
 */
function redirect(string $url): void {
    // Garante que nenhum output foi enviado antes do header
    if (headers_sent()) {
        echo "<script>window.location.href='{$url}';</script>";
    } else {
        header("Location: {$url}");
    }
    exit();
}

/**
 * Verifica se o usuário está atualmente logado.
 *
 * @return bool True se a sessão do usuário existir, false caso contrário.
 */
function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * Busca os dados completos de um usuário no banco de dados.
 *
 * @param PDO $pdo A instância da conexão PDO.
 * @param mixed $identifier O valor a ser buscado (ex: id do usuário, username).
 * @param string $field A coluna do DB para a busca (padrão: 'id').
 * @return array|false Retorna um array com os dados do usuário ou false se não for encontrado.
 */
function getUserData(PDO $pdo, $identifier, string $field = 'id') {
    $allowedFields = ['id', 'firebase_uid', 'username'];
    if (!in_array($field, $allowedFields)) {
        return false; // Previne injeção no nome da coluna
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE {$field} = :identifier LIMIT 1");
        $stmt->execute([':identifier' => $identifier]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        // Em produção, logar o erro em vez de exibi-lo
        // error_log("Erro ao buscar dados do usuário: " . $e->getMessage());
        return false;
    }
}


// --- 4. FUNÇÃO DE TRADUÇÃO (i18n) ---

/**
 * Busca uma string de texto no arquivo de idioma carregado.
 * Esta é a base para tornar o site multilíngue.
 *
 * @param string $key A chave da string de tradução (ex: 'login_button_text').
 * @return string O texto traduzido ou a própria chave se não for encontrada.
 */
function trans(string $key): string {
    // A variável $translations virá do arquivo lang/xx_XX.php
    global $translations;
    return $translations[$key] ?? $key;
}


// --- 5. FUNÇÃO DE UPLOAD DE ARQUIVOS ---

/**
 * Lida com o upload de um arquivo de forma segura.
 * Valida tipo, tamanho, move o arquivo e retorna o novo nome.
 *
 * @param array $file O array do arquivo vindo de $_FILES['input_name'].
 * @param string $destinationFolder A pasta de destino dentro de 'uploads/'.
 * @param array $allowedTypes Array com os tipos MIME permitidos (ex: ['image/jpeg', 'image/png']).
 * @param int $maxSizeMB Tamanho máximo do arquivo em Megabytes.
 * @return string O novo nome único do arquivo em caso de sucesso.
 * @throws \Exception Em caso de erro de validação ou de upload.
 */
function handleFileUpload(array $file, string $destinationFolder, array $allowedTypes, int $maxSizeMB = 5): string {
    $uploadPath = __DIR__ . '/../uploads/' . $destinationFolder . '/';

    if (!isset($file['error']) || is_array($file['error'])) {
        throw new \Exception(trans('invalid_upload_parameters'));
    }

    switch ($file['error']) {
        case UPLOAD_ERR_OK: break;
        case UPLOAD_ERR_NO_FILE: throw new \Exception(trans('no_file_sent'));
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE: throw new \Exception(trans('file_exceeds_size_limit'));
        default: throw new \Exception(trans('unknown_upload_error'));
    }

    if ($file['size'] > $maxSizeMB * 1024 * 1024) {
        throw new \Exception(str_replace(':size', $maxSizeMB, trans('file_too_large')));
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $fileType = $finfo->file($file['tmp_name']);
    if (!in_array($fileType, $allowedTypes)) {
        throw new \Exception(trans('invalid_file_type'));
    }

    // Gera um nome de arquivo novo e seguro para evitar conflitos e ataques
    $newFilename = uniqid('', true) . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
    $destination = $uploadPath . $newFilename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new \Exception(trans('failed_to_move_file'));
    }

    return $newFilename;
}