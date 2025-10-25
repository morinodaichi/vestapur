<?php
// ==========================================================================
// VERSALLES RPG - O MERCADO DE MARAVILHAS (Store) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Mercado';
require_once 'core/header.php'; // Carrega o header, que executa o auth_guard e nos dá $currentUser

// --- 2. LÓGICA DE DADOS (PLACEHOLDER) ---
// No futuro, isso virá de múltiplas consultas ao seu banco de dados.

// Item em Destaque (o "Hero")
$featuredItem = [
    'id' => 1,
    'title' => 'Versalles: Livro Básico de Regras',
    'description' => 'A fundação do universo. Explore o sistema de regras oficial de Versalles, com mecânicas de clãs, magia antiga e investigação sombria.',
    'image' => 'https://placehold.co/1200x600/0a0f1e/E8C468?text=VERSALLES+CORE+RULEBOOK',
    'price' => 'R$ 149,90',
    'slug' => 'versalles-core-rulebook'
];

// Novos Lançamentos (para a sidebar)
$newReleases = [
    ['id' => 2, 'title' => 'A Noite Eterna de Corvus', 'category' => 'Crônica Pronta', 'image' => 'https://placehold.co/100x100/0a0f1e/E8C468?text=Corvus'],
    ['id' => 3, 'title' => 'Pacote de Tokens: Horror', 'category' => 'Asset Pack', 'image' => 'https://placehold.co/100x100/4a5568/E8C468?text=Tokens'],
    ['id' => 4, 'title' => 'Sistema: Neon e Sombras', 'category' => 'Sistema de Regras', 'image' => 'https://placehold.co/100x100/E8C468/0a0f1e?text=Neon'],
];

// Itens para os Carrosséis
$popularSystems = [
    ['id' => 1, 'title' => 'Versalles: Livro Básico', 'image' => 'https://placehold.co/300x400/0a0f1e/E8C468?text=Versalles+Core'],
    ['id' => 4, 'title' => 'Sistema: Neon e Sombras', 'image' => 'https://placehold.co/300x400/E8C468/0a0f1e?text=Neon'],
    ['id' => 5, 'title' => 'Sistema: Lâminas de Prata', 'image' => 'https://placehold.co/300x400/4a5568/E8C468?text=Lâminas'],
];

$newAdventures = [
    ['id' => 2, 'title' => 'A Noite Eterna de Corvus', 'image' => 'https://placehold.co/300x400/0a0f1e/E8C468?text=Corvus'],
    ['id' => 6, 'title' => 'O Segredo do Farol', 'image' => 'https://placehold.co/300x400/4a5568/E8C468?text=Farol'],
    ['id' => 7, 'title' => 'A Queda do Barão', 'image' => 'https://placehold.co/300x400/0a0f1e/E8C468?text=Barão'],
];

?>

<div class="store-container">
    <header class="store-header">
        <h1>Bem-vindo ao Mercado, <span>@<?= sanitize($currentUser['username']) ?></span></h1>
    </header>

    <div class="store-grid">
        
        <div class="store-main-column">

            <a href="product.php?slug=<?= $featuredItem['slug'] ?>" class="featured-item-card" style="background-image: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('<?= $featuredItem['image'] ?>');">
                <div class="featured-content">
                    <h2><?= sanitize($featuredItem['title']) ?></h2>
                    <p><?= sanitize($featuredItem['description']) ?></p>
                    <span class="featured-buy-button"><?= $featuredItem['price'] ?> - Ver Mais</span>
                </div>
            </a>

            <section class="store-section">
                <header class="store-section-header">
                    <h2>Sistemas Populares</h2>
                    <a href="#">Ver todos</a>
                </header>
                <div class="store-carousel">
                    <?php foreach ($popularSystems as $system): ?>
                        <a href="product.php?id=<?= $system['id'] ?>" class="product-card">
                            <img src="<?= $system['image'] ?>" alt="Capa de <?= sanitize($system['title']) ?>" class="product-card-image">
                            <h3 class="product-card-title"><?= sanitize($system['title']) ?></h3>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="store-section">
                <header class="store-section-header">
                    <h2>Novas Crônicas</h2>
                    <a href="#">Ver todas</a>
                </header>
                <div class="store-carousel">
                    <?php foreach ($newAdventures as $adventure): ?>
                        <a href="product.php?id=<?= $adventure['id'] ?>" class="product-card">
                            <img src="<?= $adventure['image'] ?>" alt="Capa de <?= sanitize($adventure['title']) ?>" class="product-card-image">
                            <h3 class="product-card-title"><?= sanitize($adventure['title']) ?></h3>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>

        </div>

        <div class="store-sidebar-column">
            <div class="profile-widget">
                <div class="widget-header"><h2>Novos Lançamentos</h2></div>
                <div class="widget-body">
                    <ul class="sidebar-list">
                        <?php foreach ($newReleases as $item): ?>
                            <li class="sidebar-item">
                                <img src="<?= $item['image'] ?>" alt="Capa de <?= sanitize($item['title']) ?>" class="sidebar-item-thumb">
                                <div class="sidebar-item-info">
                                    <h3><?= sanitize($item['title']) ?></h3>
                                    <p><?= sanitize($item['category']) ?></p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
// O footer carregará o 'store.css' automaticamente
require_once 'core/footer.php';
?>