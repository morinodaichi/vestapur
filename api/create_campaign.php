<?php
// ==========================================================================
// VERSALLES RPG - API: FORJADOR DE CRÔNICAS (v2)
// ==========================================================================

header('Content-Type: application/json');

// Carrega o núcleo do app (DB, Funções)
require_once __DIR__ . '/../core/bootstrap.php';
// Protege o endpoint. Só usuários logados podem criar crônicas.
require_once __DIR__ . '/../core/auth_guard.php';

// --- 1. VALIDAÇÃO DA REQUISIÇÃO ---
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse('error', 'Método de requisição inválido.');
}

// O auth_guard já nos garante que $_SESSION['user_id'] existe.
$gm_user_id = $_SESSION['user_id'];

// --- 2. COLETA E SANITIZAÇÃO DOS DADOS ---
$title = sanitize($_POST['title'] ?? '');
$system = sanitize($_POST['system'] ?? '');
$description = sanitize($_POST['description'] ?? '');
$status = sanitize($_POST['status'] ?? 'Recrutando');
$next_session = sanitize($_POST['next_session'] ?? '');

// Validação básica
if (empty($title) || empty($system) || empty($description)) {
    jsonResponse('error', 'Título, Sistema e Descrição são campos obrigatórios.');
}

// --- 3. PROCESSAMENTO DO UPLOAD DO BANNER ---
$bannerFilename = null;
if (isset($_FILES['banner_image']) && $_FILES['banner_image']['error'] === UPLOAD_ERR_OK) {
    try {
        $allowedImageTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        // Usamos a função handleFileUpload() que já existe em core/functions.php
        $bannerFilename = handleFileUpload($_FILES['banner_image'], 'profile_banners', $allowedImageTypes, 5);
    } catch (Exception $e) {
        jsonResponse('error', 'Erro no upload da imagem: ' . $e->getMessage());
    }
}

// --- 4. TRANSAÇÃO DO BANCO DE DADOS ---
// Usamos uma transação para garantir que ambas as tabelas (campaigns e campaign_members)
// sejam atualizadas com sucesso. Se uma falhar, as duas são revertidas.

try {
    $pdo->beginTransaction();

    // Passo 4.1: Inserir a nova crônica na tabela 'campaigns'
    $sql_campaign = "INSERT INTO campaigns (gm_user_id, title, system, description, banner_image, status, next_session) 
                     VALUES (:gm_user_id, :title, :system, :description, :banner_image, :status, :next_session)";
    
    $stmt_campaign = $pdo->prepare($sql_campaign);
    $stmt_campaign->execute([
        ':gm_user_id' => $gm_user_id,
        ':title' => $title,
        ':system' => $system,
        ':description' => $description,
        ':banner_image' => $bannerFilename,
        ':status' => $status,
        ':next_session' => $next_session
    ]);

    // Passo 4.2: Obter o ID da crônica que acabamos de criar
    $new_campaign_id = $pdo->lastInsertId();

    // Passo 4.3: Inserir o criador como 'Mestre' na tabela 'campaign_members'
    $sql_member = "INSERT INTO campaign_members (campaign_id, user_id, role) 
                   VALUES (:campaign_id, :user_id, 'Mestre')";
    
    $stmt_member = $pdo->prepare($sql_member);
    $stmt_member->execute([
        ':campaign_id' => $new_campaign_id,
        ':user_id' => $gm_user_id
    ]);

    // Passo 4.4: Confirmar a transação
    $pdo->commit();

    // --- 5. RESPOSTA DE SUCESSO ---
    // Envia a resposta de sucesso com o ID da nova crônica,
    // para que o JavaScript possa redirecionar o usuário.
    jsonResponse('success', 'Crônica forjada com sucesso!', [
        'id' => $new_campaign_id
    ]);

} catch (PDOException $e) {
    // Em caso de erro, reverte a transação
    $pdo->rollBack();
    // Em produção, logar o erro: error_log($e->getMessage());
    jsonResponse('error', 'Erro ao salvar a crônica no banco de dados.');
}