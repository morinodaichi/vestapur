<?php
// ==========================================================================
// VERSALLES RPG - A TAVERNA (Procurando Grupo / LFG) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'A Taverna (Procurando Grupo)';
require_once 'core/header.php'; // Carrega o header, que executa o auth_guard e nos dá $currentUser

// --- 2. LÓGICA DE DADOS (PLACEHOLDER) ---
// No futuro, isso será uma consulta SQL complexa: "SELECT * FROM campaigns WHERE status = 'recruiting'"
// Vamos usar dados de placeholder para construir o design.
$openGames = [
    [
        'id' => 1,
        'title' => 'A Noite Eterna de Corvus',
        'gm' => 'Mestre_Caligo',
        'system' => 'Chamado de Cthulhu',
        'slots_filled' => 3,
        'slots_total' => 5,
        'schedule' => 'Sextas, 20:00 (GMT-3)',
        'image' => 'https://placehold.co/600x400/0a0f1e/E8C468?text=Aventura+de+Horror',
        'tags' => ['Horror', 'Investigação']
    ],
    [
        'id' => 2,
        'title' => 'As Areias do Tempo de Zarthus',
        'gm' => 'Aria_Aventureira',
        'system' => 'Dungeons & Dragons 5e',
        'slots_filled' => 4,
        'slots_total' => 6,
        'schedule' => 'Sábados, 15:00 (GMT-3)',
        'image' => 'https://placehold.co/600x400/4a5568/E8C468?text=Fantasia+Medieval',
        'tags' => ['Medieval', 'Exploração']
    ],
    [
        'id' => 3,
        'title' => 'Neon e Sombras',
        'gm' => 'CyberMori',
        'system' => 'Cyberpunk RED',
        'slots_filled' => 2,
        'slots_total' => 4,
        'schedule' => 'Quinzenal, Terças',
        'image' => 'https://placehold.co/600x400/E8C468/0a0f1e?text=Sci-Fi+Urbano',
        'tags' => ['Cyberpunk', 'Ação']
    ],
];

?>

<div class="lfg-container">
    <header class="page-header">
        <h1 class="page-title">A Taverna</h1>
        <p class="page-subtitle">Encontre sua próxima grande aventura ou recrute para sua crônica.</p>
    </header>

    <div class="lfg-action-bar">
        <div class="lfg-filters">
            <div class="select-group">
                <select id="filter-system" name="system">
                    <option value="">Todos os Sistemas</option>
                    <option value="dnd5e">D&D 5e</option>
                    <option value="cthulhu">Chamado de Cthulhu</option>
                    <option value="versalles">Versalles</option>
                </select>
            </div>
            <div class="select-group">
                <select id="filter-genre" name="genre">
                    <option value="">Todos os Gêneros</option>
                    <option value="Medieval">Medieval</option>
                    <option value="Horror">Horror</option>
                    <option value="Investigação">Investigação</option>
                    <option value="Cyberpunk">Cyberpunk</option>
                </select>
            </div>
        </div>
        <a href="campaign-create.php" class="lfg-post-button">Publicar Crônica</a>
    </div>

    <div class="lfg-grid">
        <?php if (empty($openGames)): ?>
            <p class="lfg-empty-message">A taverna está quieta... Nenhuma crônica sendo recrutada no momento.</p>
        <?php else: ?>
            <?php foreach ($openGames as $game): ?>
                <div class="game-card">
                    <div class="game-card-banner" style="background-image: url('<?= $game['image'] ?>');">
                        <div class="game-tags">
                            <?php foreach ($game['tags'] as $tag): ?>
                                <span class="tag"><?= $tag ?></span>
                            <?php endforeach; ?>
                        </div>
                        <span class="game-slots"><?= $game['slots_filled'] ?> / <?= $game['slots_total'] ?> Vagas</span>
                    </div>
                    <div class="game-card-content">
                        <h3 class="game-title"><?= sanitize($game['title']) ?></h3>
                        <p class="game-master">Mestre: <strong>@<?= sanitize($game['gm']) ?></strong></p>
                        <p class="game-system">Sistema: <?= sanitize($game['system']) ?></p>
                    </div>
                    <div class="game-card-footer">
                        <span class="game-schedule"><?= sanitize($game['schedule']) ?></span>
                        <a href="campaign-hub.php?id=<?= $game['id'] ?>" class="game-apply-button">Ver Detalhes</a>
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