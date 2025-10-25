<?php
// ==========================================================================
// VERSALLES RPG - A PÁGINA DA RELÍQUIA (Produto) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
// (Não definimos o $pageTitle ainda, faremos isso após buscar o produto)
require_once 'core/db_connect.php';
require_once 'core/functions.php'; // Carrega o core, mas não o auth_guard (página pública)

// --- 2. LÓGICA DE DADOS (PLACEHOLDER) ---
// Em um app real, você pegaria o 'id' ou 'slug' do $_GET
// $slug = $_GET['slug'] ?? null;
// $product = $pdo->query("SELECT * FROM products WHERE slug = :slug")->fetch();

// Vamos simular os dados do produto que o usuário clicou:
$product = [
    'id' => 1,
    'title' => 'Versalles: Livro Básico de Regras',
    'slug' => 'versalles-core-rulebook',
    'creator' => 'CoffeeChroma Studios',
    'price' => 'R$ 149,90',
    'image_main' => 'https://placehold.co/600x800/0a0f1e/E8C468?text=Capa+Principal',
    'images_gallery' => [
        'https://placehold.co/600x400/0a0f1e/E8C468?text=Página+Interna+1',
        'https://placehold.co/600x400/4a5568/E8C468?text=Página+Interna+2',
        'https://placehold.co/600x400/E8C468/0a0f1e?text=Mapa+Mundi',
    ],
    'description' => "Adentre um mundo de elegância sombria e horror gótico. O Livro Básico de Regras de Versalles é seu portal para um universo onde a intriga palaciana encontra o terror cósmico.\n\nEste livro digital de 300 páginas contém:\n- O sistema de regras completo de Versalles.\n- Criação de personagem detalhada, incluindo 6 clãs únicos.\n- Um bestiário com mais de 50 criaturas aterrorizantes.\n- Uma aventura introdutória: 'O Baile dos Condenados'.",
    'system_req' => 'Compatível com Foundry VTT (Módulo Incluso) e Roll20.',
    'rating' => 4.8,
    'review_count' => 132,
];

$reviews = [
    ['user' => 'Arcanist_Alex', 'avatar' => 'https://placehold.co/100x100/4a5568/E8C468?text=A', 'rating' => 5, 'comment' => 'Absolutamente incrível. O sistema de clãs é genial e a arte é de tirar o fôlego.'],
    ['user' => 'Rogue_Shadow', 'avatar' => 'https://placehold.co/100x100/4a5568/E8C468?text=R', 'rating' => 4, 'comment' => 'Muito bom! A aventura introdutória é um pouco linear, mas o mundo é fantástico.'],
];

// Se o produto não for encontrado (lógica real)
if (!$product) {
    http_response_code(404);
    $pageTitle = 'Relíquia Não Encontrada';
    require_once 'core/header.php';
    echo '<div class="page-error-message">A relíquia que você procura se perdeu nas brumas...</div>';
    require_once 'core/footer.php';
    exit();
}

// --- 3. CONFIGURAÇÃO FINAL DA PÁGINA E HEADER ---
$pageTitle = sanitize($product['title']);
require_once 'core/header.php'; // Carrega o header
?>

<div class="product-container">

    <div class="product-grid-main">
        
        <div class="product-gallery">
            <div class="gallery-main-image">
                <img src="<?= $product['image_main'] ?>" alt="Capa de <?= sanitize($product['title']) ?>">
            </div>
            <div class="gallery-thumbnails">
                <?php foreach ($product['images_gallery'] as $thumb): ?>
                    <img src="<?= $thumb ?>" alt="Preview do produto" class="thumbnail">
                <?php endforeach; ?>
            </div>
        </div>

        <div class="product-info">
            <h1 class="product-title"><?= sanitize($product['title']) ?></h1>
            <h2 class="product-creator">Criado por: <a href="profile.php?user=<?= sanitize($product['creator']) ?>"><?= sanitize($product['creator']) ?></a></h2>
            
            <div class="product-rating">
                <span class="rating-stars">★★★★☆</span> <span class="rating-count">(<?= $product['review_count'] ?> avaliações)</span>
            </div>

            <div class="product-price"><?= sanitize($product['price']) ?></div>
            
            <div class="product-actions">
                <button class="product-buy-button">Adicionar ao Carrinho</button>
                <button class="product-wishlist-button">Adicionar à Lista de Desejos</button>
            </div>

            <div class="product-meta">
                <h3>Sobre esta Relíquia</h3>
                <p><strong>Requisitos:</strong> <?= sanitize($product['system_req']) ?></p>
                <p><strong>Tipo:</strong> Livro Digital (PDF)</p>
                <p><strong>Publicado:</strong> 15 de Outubro, 2025</p>
            </div>
        </div>

    </div>

    <div class="product-details-grid">
        
        <div class="product-description">
            <div class="profile-widget">
                <div class="widget-header"><h2>Descrição da Relíquia</h2></div>
                <div class="widget-body">
                    <p><?= nl2br(sanitize($product['description'])) ?></p>
                </div>
            </div>
        </div>

        <div class="product-reviews">
            <div class="profile-widget">
                <div class="widget-header"><h2>Avaliações dos Aventureiros</h2></div>
                <div class="widget-body">
                    <ul class="review-list">
                        <?php foreach ($reviews as $review): ?>
                            <li class="review-card">
                                <div class="review-user">
                                    <img src="<?= $review['avatar'] ?>" alt="Avatar de <?= sanitize($review['user']) ?>" class="review-avatar">
                                    <span class="review-username">@<?= sanitize($review['user']) ?></span>
                                    <span class="review-rating"><?= $review['rating'] ?>/5 ★</span>
                                </div>
                                <p class="review-comment"><?= sanitize($review['comment']) ?></p>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="#" class="product-all-reviews-button">Ver todas as <?= $product['review_count'] ?> avaliações</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// --- 5. INCLUIR O FOOTER ---
require_once 'core/footer.php';
?>