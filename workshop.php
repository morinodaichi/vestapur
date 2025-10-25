<?php
// ==========================================================================
// VERSALLES RPG - A OFICINA DE CRIAÇÃO (Workshop) (v3 - Estilo Comunidade Steam)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Oficina de Criação';
require_once 'core/header.php'; // Carrega o header, que executa o auth_guard

// --- 2. LÓGICA DE DADOS (REAL) ---
// Busca os itens aprovados da oficina, fazendo JOIN com a tabela users para pegar o nome do autor.
// (Esta consulta busca dados para a aba "Itens")
$sql = "SELECT w.*, u.username as author_username
        FROM workshop_items w
        JOIN users u ON w.user_id = u.id
        WHERE w.status = 'approved'
        ORDER BY w.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$workshopItems = $stmt->fetchAll();

?>

<div class="workshop-container">
    <header class="page-header">
        <h1 class="page-title">Oficina de Criação</h1>
        <p class="page-subtitle">Explore criações, mods e ferramentas forjadas pela comunidade.</p>
    </header>

    <nav class="workshop-nav">
        <a href="#tab-items" class="workshop-tab-link active">Itens</a>
        <a href="#tab-discussions" class="workshop-tab-link">Discussões</a>
        <a href="#tab-guides" class="workshop-tab-link">Guias</a>
        </nav>

    <div class="workshop-content">

        <div id="tab-items" class="workshop-content-pane active">

            <div class="workshop-action-bar">
                <div class="workshop-filters">
                    <div class="select-group">
                        <select id="filter-system" name="system">
                            <option value="">Todos os Sistemas</option>
                            <option value="Versalles">Versalles</option>
                            <option value="D&D 5e">D&D 5e</option>
                            <option value="Chamado de Cthulhu">Chamado de Cthulhu</option>
                            <option value="Outro">Outro</option>
                        </select>
                    </div>
                    <div class="select-group">
                        <select id="filter-type" name="type">
                            <option value="">Todos os Tipos</option>
                            <option value="Aventura">Aventura</option>
                            <option value="Bestiário">Bestiário</option>
                            <option value="Mapas">Mapas</option>
                            <option value="Tokens">Tokens</option>
                            <option value="Sistema">Sistema</option>
                            </select>
                    </div>
                    <div class="form-group search-group">
                        <input type="text" id="workshop-search" name="search" required placeholder=" ">
                        <label for="workshop-search">Buscar itens...</label>
                    </div>
                </div>
                <a href="workshop-upload.php" class="workshop-upload-button">Publicar Criação</a>
            </div>

            <div class="workshop-grid">
                <?php if (empty($workshopItems)): ?>
                    <p class="workshop-empty-message">A oficina está silenciosa... <a href="workshop-upload.php">Seja o primeiro a forjar uma nova criação!</a></p>
                <?php else: ?>
                    <?php foreach ($workshopItems as $item): ?>
                        <a href="workshop-item.php?id=<?= $item['id'] ?>" class="workshop-card">
                            <div class="workshop-card-banner" style="background-image: url('<?= $item['preview_image'] ? 'uploads/workshop_previews/' . sanitize($item['preview_image']) : 'https://placehold.co/600x400/0a0f1e/E8C468?text=Preview' ?>');">
                                <span class="workshop-item-type"><?= sanitize($item['type']) ?></span>
                            </div>
                            <div class="workshop-card-content">
                                <h3 class="workshop-card-title"><?= sanitize($item['title']) ?></h3>
                                <p class="workshop-card-author">Por: <strong><a href="profile.php?user=<?= sanitize($item['author_username']) ?>">@<?= sanitize($item['author_username']) ?></a></strong></p>
                            </div>
                            <div class="workshop-card-footer">
                                <span class="workshop-stats">
                                    <span class="icon-star">★</span> <?= number_format($item['rating'], 1) ?>
                                </span>
                                <span class="workshop-stats">
                                    <span class="icon-download">↓</span> <?= $item['downloads'] ?>
                                </span>
                                <?php if ($item['system']): ?>
                                    <span class="workshop-system-tag"><?= sanitize($item['system']) ?></span>
                                <?php endif; ?>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <div id="tab-discussions" class="workshop-content-pane">
            <div class="discussions-hub-grid">

                <div class="discussions-main-content">

                    <section class="featured-posts-section">
                        <h2>Tópicos em Destaque da Semana</h2>
                        <div class="featured-posts-grid">
                            <?php
                            // --- PLACEHOLDER: Posts em Destaque (Buscar no DB no futuro) ---
                            $featuredPosts = [
                                ['id' => 101, 'title' => 'Melhores builds para Contrato de Sangue?', 'author' => 'Lobisomem_Alfa', 'replies' => 58, 'image' => 'contrato_banner.jpg'],
                                ['id' => 102, 'title' => 'Ideias para aventuras Marxpunk em Cronofobia', 'author' => 'Camarada_77', 'replies' => 42, 'image' => '3.jpg'],
                                ['id' => 103, 'title' => 'Como mestrar Souls Of Abiss sem TPK na primeira sessão?', 'author' => 'Undead_Knight', 'replies' => 35, 'image' => 'souls_banner.jpg'], // Placeholder image name
                            ];
                            foreach ($featuredPosts as $post): ?>
                                <a href="workshop-discussion.php?id=<?= $post['id'] ?>" class="featured-post-card">
                                    <div class="featured-post-image" style="background-image: url('uploads/banners/<?= sanitize($post['image']) // Ajuste a pasta se necessário ?>');"></div>
                                    <div class="featured-post-info">
                                        <h3><?= sanitize($post['title']) ?></h3>
                                        <span>por @<?= sanitize($post['author']) ?> | <?= $post['replies'] ?> respostas</span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <section class="recent-posts-section">
                        <h2>Discussões Recentes</h2>
                        <div class="recent-posts-grid">
                             <?php
                            // --- PLACEHOLDER: Posts Recentes (Buscar no DB no futuro) ---
                            $recentPosts = [
                                ['id' => 104, 'title' => 'Dúvida sobre regra de Perseguição em Inseption', 'author' => 'Detetive_Noir', 'replies' => 5],
                                ['id' => 105, 'title' => 'Compartilhem seus personagens favoritos de Versalles!', 'author' => 'Lady_Elara', 'replies' => 12],
                                ['id' => 106, 'title' => 'Qual o melhor suplemento para Souls Of Abiss?', 'author' => 'Abysswalker', 'replies' => 8],
                                ['id' => 107, 'title' => 'Homebrew: Nova Linhagem Vampírica (Contrato)', 'author' => 'NosferatuBR', 'replies' => 21],
                                ['id' => 108, 'title' => 'Ajuda com Gancho para Cronofobia', 'author' => 'TimeTravelerX', 'replies' => 3],
                                ['id' => 109, 'title' => 'Inspirações de Filmes para Inseption RPG', 'author' => 'Cinefilo_RPGista', 'replies' => 15],
                            ];
                            foreach ($recentPosts as $post): ?>
                                <a href="workshop-discussion.php?id=<?= $post['id'] ?>" class="recent-post-card">
                                    <h4><?= sanitize($post['title']) ?></h4>
                                    <div class="recent-post-meta">
                                        <span>por @<?= sanitize($post['author']) ?></span>
                                        <span><?= $post['replies'] ?> Respostas</span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </section>
                </div>

                <aside class="discussions-sidebar">
                    <a href="workshop-discussion-create.php" class="create-topic-button">Iniciar Nova Discussão</a>

                    <div class="profile-widget filter-widget">
                        <div class="widget-header"><h2>Filtrar por Jogo</h2></div>
                        <div class="widget-body">
                            <ul class="filter-list">
                                <li><a href="#">Todos</a></li>
                                <li><a href="#">Versalles RPG</a></li>
                                <li><a href="#">Inseption RPG</a></li>
                                <li><a href="#">Contrato de Sangue</a></li>
                                <li><a href="#">Souls Of Abiss</a></li>
                                <li><a href="#">Cronofobia RPG</a></li>
                                <li><a href="#">Outros Sistemas</a></li>
                            </ul>
                        </div>
                    </div>

                    <div class="profile-widget filter-widget">
                        <div class="widget-header"><h2>Filtrar por Categoria</h2></div>
                        <div class="widget-body">
                             <ul class="filter-list">
                                <li><a href="#">Todos</a></li>
                                <li><a href="#">Dúvidas de Regras</a></li>
                                <li><a href="#">Ideias de Aventuras</a></li>
                                <li><a href="#">Homebrew & Criações</a></li>
                                <li><a href="#">Procurando Grupo (Discussão)</a></li>
                                <li><a href="#">Feedback da Plataforma</a></li>
                            </ul>
                        </div>
                    </div>
                     <div class="profile-widget filter-widget">
                        <div class="widget-header"><h2>Ordenar Por</h2></div>
                        <div class="widget-body">
                             <ul class="filter-list">
                                <li><a href="#">Mais Recentes</a></li>
                                <li><a href="#">Mais Populares (Respostas)</a></li>
                                <li><a href="#">Mais Populares (Semana)</a></li>
                            </ul>
                        </div>
                    </div>
                </aside>
            </div>
        </div>


        <div id="tab-guides" class="workshop-content-pane">
             <div class="placeholder-content">
                <h3>Guias e Tutoriais</h3>
                <p>Em breve: Guias criados pela comunidade para ajudar Mestres e Jogadores.</p>
                 </div>
        </div>

    </div> </div>

<?php
// --- 4. INCLUIR O FOOTER ---
// O JS das abas já está sendo carregado
require_once 'core/footer.php';
?>