<?php
// ==========================================================================
// VERSALLES RPG - A ARCA DOS DESEJOS (Wishlist) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Lista de Desejos';
require_once 'core/header.php'; // Carrega o header, que executa o auth_guard

// --- 2. LÓGICA DE DADOS (PLACEHOLDER) ---
// No futuro, isso será uma consulta SQL: "SELECT p.* FROM products p 
// JOIN user_wishlist uw ON p.id = uw.product_id 
// WHERE uw.user_id = $currentUser['id']"

// Vamos usar dados de placeholder para construir o design.
$wishlistItems = [
    [
        'id' => 3,
        'title' => 'Pacote de Mapas: Cidades Medievais',
        'creator' => 'Aria_Aventureira',
        'image' => 'https://placehold.co/300x400/4a5568/E8C468?text=Map+Pack',
        'price' => 'R$ 49,90',
        'store_link' => 'product.php?slug=map-pack-medieval'
    ],
    [
        'id' => 4,
        'title' => 'Trilha Sonora: Ecos de Zarthus',
        'creator' => 'Bard_Elara',
        'image' => 'https://placehold.co/300x400/E8C468/0a0f1e?text=Soundtrack',
        'price' => 'R$ 29,90',
        'store_link' => 'product.php?slug=ecos-de-zarthus-ost'
    ],
    [
        'id' => 5,
        'title' => 'Sistema: Lâminas de Prata',
        'creator' => 'CoffeeChroma Studios',
        'image' => 'https://placehold.co/300x400/4a5568/E8C468?text=Lâminas',
        'price' => 'R$ 89,90',
        'store_link' => 'product.php?slug=laminas-de-prata'
    ],
];

?>

<div class="wishlist-container">
    <header class="page-header">
        <h1 class="page-title">Lista de Desejos</h1>
        <p class="page-subtitle">Os tesouros e relíquias que você cobiça para suas próximas aventuras.</p>
    </header>

    <div class="wishlist-content">
        <?php if (empty($wishlistItems)): ?>
            <div class="wishlist-empty-message">
                <h2>Sua arca está vazia.</h2>
                <p>Explore o <a href="store.php">Mercado</a> para encontrar relíquias dignas de seus desejos.</p>
            </div>
        <?php else: ?>
            <ul class="wishlist-list">
                <?php foreach ($wishlistItems as $item): ?>
                    <li class="wishlist-card">
                        <a href="<?= $item['store_link'] ?>" class="wishlist-item-image-link">
                            <img src="<?= $item['image'] ?>" alt="Capa de <?= sanitize($item['title']) ?>" class="wishlist-item-image">
                        </a>
                        <div class="wishlist-item-info">
                            <h3 class="wishlist-item-title"><a href="<?= $item['store_link'] ?>"><?= sanitize($item['title']) ?></a></h3>
                            <p class="wishlist-item-creator">Por: <a href="profile.php?user=<?= sanitize($item['creator']) ?>">@<?= sanitize($item['creator']) ?></a></p>
                        </div>
                        <div class="wishlist-item-price">
                            <span><?= sanitize($item['price']) ?></span>
                        </div>
                        <div class="wishlist-item-actions">
                            <button class="wishlist-button add-to-cart">Adicionar ao Carrinho</button>
                            <button class="wishlist-button remove">Remover</button>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
require_once 'core/footer.php';
?>