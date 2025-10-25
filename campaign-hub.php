<?php
// ==========================================================================
// VERSALLES RPG - O QUARTEL-GENERAL (Hub da Crônica) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP: CARREGAR O NÚCLEO ---
require_once 'core/db_connect.php';
require_once 'core/functions.php'; // Isso já inicia a sessão

// --- 2. LÓGICA DE DADOS: QUAL CRÔNICA? ---
$campaign_id = $_GET['id'] ?? null;

if (empty($campaign_id)) {
    http_response_code(404);
    $pageTitle = 'Crônica Não Encontrada';
    require_once 'core/header.php';
    echo '<div class="page-error-message">A crônica que você procura não foi encontrada.</div>';
    require_once 'core/footer.php';
    exit();
}

// --- 3. LÓGICA DE DADOS (PLACEHOLDER) ---
// Em um app real, esta seria uma consulta SQL complexa para buscar a campanha
// e seus membros, logs e galeria.

// $campaign = $pdo->query("SELECT * FROM campaigns WHERE id = $campaign_id")->fetch();
// $players = $pdo->query("SELECT u.*, cm.role FROM users u ... WHERE cm.campaign_id = $campaign_id")->fetchAll();
// $logs = $pdo->query("SELECT * FROM campaign_logs WHERE campaign_id = $campaign_id ORDER BY session_date DESC")->fetchAll();

// Vamos simular os dados:
$campaign = [
    'id' => $campaign_id,
    'title' => 'As Areias do Tempo de Zarthus',
    'system' => 'Dungeons & Dragons 5e',
    'gm_username' => 'Aria_Aventureira',
    'next_session' => 'Sábado, 25/10 @ 15:00',
    'image' => 'https://placehold.co/1600x500/4a5568/E8C468?text=As+Areias+do+Tempo',
];

$players = [
    ['username' => 'Aria_Aventureira', 'avatar' => 'https://placehold.co/100x100/4a5568/E8C468?text=A', 'role' => 'Mestre', 'char_name' => 'A Mestra'],
    ['username' => $currentUser['username'], 'avatar' => $avatarUrl, 'role' => 'Jogador', 'char_name' => 'Kaelen, o Bárbaro'],
    ['username' => 'Sir_Gawain', 'avatar' => 'https://placehold.co/100x100/0a0f1e/E8C468?text=G', 'role' => 'Jogador', 'char_name' => 'Lyra, a Clériga'],
    ['username' => 'Bard_Elara', 'avatar' => 'https://placehold.co/100x100/0a0f1e/E8C468?text=E', 'role' => 'Jogador', 'char_name' => 'Riven, o Ladino'],
];

$logs = [
    ['title' => 'Sessão 3: O Templo da Serpente', 'date' => '18/10/2025', 'summary' => 'Os aventureiros adentraram o templo, evitando armadilhas...'],
    ['title' => 'Sessão 2: A Perseguição no Oásis', 'date' => '11/10/2025', 'summary' => 'Após a negociação falha, a guilda dos ladrões nos perseguiu...'],
    ['title' => 'Sessão 1: O Encontro na Estalagem', 'date' => '04/10/2025', 'summary' => 'Nossos heróis se encontram em uma taverna empoeirada...'],
];

$gallery = [
    'https://placehold.co/600x400/0a0f1e/E8C468?text=Mapa+do+Templo',
    'https://placehold.co/600x400/4a5568/E8C468?text=NPC:+Líder+da+Guilda',
    'https://placehold.co/600x400/E8C468/0a0f1e?text=Arte+do+Kaelen',
];


// --- 4. LÓGICA DE PERMISSÃO ---
// O visitante logado é membro desta campanha?
$isMember = false;
$userRole = '';
foreach ($players as $player) {
    if ($player['username'] === $currentUser['username']) {
        $isMember = true;
        $userRole = $player['role'];
        break;
    }
}

// **SEGURANÇA CRÍTICA**
if (!$isMember) {
    http_response_code(403); // Proibido
    $pageTitle = 'Acesso Negado';
    require_once 'core/header.php';
    echo '<div class="page-error-message">Você não é um membro desta crônica e não pode ver seus segredos.</div>';
    require_once 'core/footer.php';
    exit();
}

$isMestre = ($userRole === 'Mestre');

// --- 5. CONFIGURAÇÃO DINÂMICA DA PÁGINA ---
$pageTitle = sanitize($campaign['title']);
$bodyClasses = 'hub-page'; // Classe especial para esta página

// --- 6. INCLUIR O HEADER ---
require_once 'core/header.php';
?>

<header class="hub-header" style="background-image: linear-gradient(rgba(10, 15, 30, 0.8), rgba(10, 15, 30, 0.8)), url('<?= $campaign['image'] ?>');">
    <div class="hub-header-content">
        <h1 class="hub-title"><?= sanitize($campaign['title']) ?></h1>
        <p class="hub-system"><?= sanitize($campaign['system']) ?></p>
    </div>
</header>

<div class="hub-info-bar">
    <div class="info-item">
        <span class="info-label">Mestre</span>
        <span class="info-value">@<?= sanitize($campaign['gm_username']) ?></span>
    </div>
    <div class="info-item">
        <span class="info-label">Próxima Sessão</span>
        <span class="info-value"><?= sanitize($campaign['next_session']) ?></span>
    </div>
    <div class="info-item">
        <span class="info-label">Jogadores</span>
        <span class="info-value"><?= count($players) ?> Membros</span>
    </div>
    <?php if ($isMestre): ?>
        <a href="campaign-settings.php?id=<?= $campaign_id ?>" class="hub-mestre-button">Gerenciar Crônica</a>
    <?php endif; ?>
</div>

<div class="hub-container">
    <nav class="hub-nav">
        <a href="#tab-diary" class="hub-tab-link active">Diário de Bordo</a>
        <a href="#tab-players" class="hub-tab-link">Personagens</a>
        <a href="#tab-gallery" class="hub-tab-link">Galeria</a>
    </nav>

    <div class="hub-content">
        
        <div id="tab-diary" class="hub-content-pane active">
            <?php if ($isMestre): ?>
                <a href="#" class="hub-mestre-button small">Novo Registro no Diário</a>
            <?php endif; ?>
            
            <div class="diary-list">
                <?php foreach ($logs as $log): ?>
                    <div class="log-entry profile-widget">
                        <div class="widget-header">
                            <h2><?= sanitize($log['title']) ?> - <span class="log-date"><?= $log['date'] ?></span></h2>
                        </div>
                        <div class="widget-body">
                            <p><?= sanitize($log['summary']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div id="tab-players" class="hub-content-pane">
            <div class="player-grid">
                <?php foreach ($players as $player): ?>
                    <div class="player-card">
                        <img src="<?= $player['avatar'] ?>" alt="Avatar de <?= sanitize($player['username']) ?>" class="player-avatar">
                        <h4 class="player-char-name"><?= sanitize($player['char_name']) ?></h4>
                        <span class="player-username">@<?= sanitize($player['username']) ?></span>
                        <span class="player-role <?= strtolower($player['role']) ?>"><?= $player['role'] ?></span>
                        <a href="#" class="player-sheet-button">Ver Ficha</a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div id="tab-gallery" class="hub-content-pane">
             <?php if ($isMestre): ?>
                <a href="#" class="hub-mestre-button small">Adicionar Imagem</a>
            <?php endif; ?>

            <div class="gallery-grid">
                <?php foreach ($gallery as $image): ?>
                    <a href="<?= $image ?>" class="gallery-item" style="background-image: url('<?= $image ?>');"></a>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</div>

<?php
// --- 8. INCLUIR O FOOTER ---
// Vamos carregar um JS customizado para as abas
require_once 'core/footer.php';
?>