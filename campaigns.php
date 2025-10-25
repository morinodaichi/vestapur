<?php
// ==========================================================================
// VERSALLES RPG - O GRIMÓRIO (Minhas Crônicas) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Minhas Crônicas';
require_once 'core/header.php'; // Carrega o header, que executa o auth_guard e nos dá $currentUser

// --- 2. LÓGICA DE DADOS (AGORA É REAL!) ---
// Removemos o array de placeholder e buscamos no banco de dados.
// Esta consulta busca todas as crônicas (c.*) e o papel do usuário (cm.role)
// onde o ID do usuário logado ($currentUser['id']) está na tabela de membros.
// Também buscamos o nome do mestre (u.username) para exibir no card.

$user_id = $currentUser['id'];

$sql = "SELECT c.*, cm.role, u.username as gm
        FROM campaigns c
        JOIN campaign_members cm ON c.id = cm.campaign_id
        JOIN users u ON c.gm_user_id = u.id
        WHERE cm.user_id = :user_id
        ORDER BY c.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':user_id' => $user_id]);
$myCampaigns = $stmt->fetchAll();

// O array $myCampaigns agora está vazio (se o usuário não tiver crônicas)
// ou preenchido com dados reais do banco. A lógica do HTML abaixo
// cuidará de exibir a mensagem correta.

?>

<div class="campaign-container">
    <header class="page-header">
        <h1 class="page-title">Minhas Crônicas</h1>
        <p class="page-subtitle">Todas as aventuras que você joga ou mestra em um só lugar.</p>
    </header>

    <div class="campaign-action-bar">
        <a href="campaign-create.php" class="create-campaign-button">Criar Nova Crônica</a>
    </div>

    <div class="campaign-grid">
        <?php if (empty($myCampaigns)): ?>
            <p class="campaign-empty-message">Seu grimório está vazio. <a href="lfg.php">Encontre uma aventura na Taverna</a> ou <a href="campaign-create.php">crie a sua</a>!</p>
        <?php else: ?>
            <?php foreach ($myCampaigns as $campaign): ?>
                <div class="campaign-card">
                    <div class="campaign-card-banner" style="background-image: url('<?= $campaign['banner_image'] ? 'uploads/profile_banners/' . $campaign['banner_image'] : 'https://placehold.co/600x400/0a0f1e/E8C468?text=Sem+Banner' ?>');">
                        <span class="campaign-role <?= strtolower($campaign['role']) ?>"><?= $campaign['role'] ?></span>
                    </div>
                    <div class="campaign-card-content">
                        <h3 class="campaign-title"><?= sanitize($campaign['title']) ?></h3>
                        <p class="campaign-system">Sistema: <?= sanitize($campaign['system']) ?></p>
                        <p class="campaign-master">
                            <?= $campaign['role'] === 'Mestre' ? 'Você é o Mestre' : 'Mestre: <strong>@' . sanitize($campaign['gm']) . '</strong>' ?>
                        </p>
                    </div>
                    <div class="campaign-card-footer">
                        <span class="campaign-next-session"><?= sanitize($campaign['next_session'] ?: 'Não definida') ?></span>
                        <a href="campaign-hub.php?id=<?= $campaign['id'] ?>" class="campaign-continue-button">Abrir Crônica</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
require_once 'core/footer.php';
?>