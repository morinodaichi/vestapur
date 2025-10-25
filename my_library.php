<?php
// ==========================================================================
// VERSALLES RPG - A ESTANTE (Minha Biblioteca) (v2 - Estilo Steam)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Minha Estante';
require_once 'core/header.php'; // Carrega o header, que executa o auth_guard

// --- 2. LÓGICA DE DADOS (REAL) ---
// Busca todos os produtos que o usuário logado comprou,
// fazendo um JOIN com a tabela de produtos.
$user_id = $currentUser['id'];

$sql = "SELECT p.*, p.slug as product_slug 
        FROM products p
        JOIN user_purchases up ON p.id = up.product_id
        WHERE up.user_id = :user_id
        ORDER BY p.title ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute([':user_id' => $user_id]);
$myLibraryItems = $stmt->fetchAll();

// Pega o primeiro item da lista para exibir como "selecionado"
// (ou null se a biblioteca estiver vazia)
$selectedItem = $myLibraryItems[0] ?? null;

?>

<div class="library-steam-container">
    
    <aside class="library-sidebar">
        <div class="sidebar-search-bar">
            <input type="text" id="library-search" placeholder="Buscar na estante...">
        </div>
        
        <ul class="game-list">
            <?php if (empty($myLibraryItems)): ?>
                <li class="library-empty-message">Sua estante está vazia. <a href="store.php">Visite o Mercado</a>.</li>
            <?php else: ?>
                <?php foreach ($myLibraryItems as $index => $item): ?>
                    <li class="game-list-item <?= $index === 0 ? 'active' : '' ?>" 
                        data-title="<?= sanitize($item['title']) ?>"
                        data-description="<?= sanitize($item['description']) ?>"
                        data-banner="uploads/banners/<?= sanitize($item['image_banner']) // Ajuste a pasta se necessário ?>"
                        data-download="product_page.php?slug=<?= sanitize($item['product_slug']) // Link para a página do produto ?>">
                        
                        <?= sanitize($item['title']) ?>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </aside>

    <main class="library-main-content">
        <?php if ($selectedItem): ?>
            <div id="hero-banner" style="background-image: url('uploads/banners/<?= sanitize($selectedItem['image_banner']) ?>');">
                </div>
            
            <div class="hero-content">
                <h1 id="hero-title"><?= sanitize($selectedItem['title']) ?></h1>
                <p id="hero-description"><?= sanitize($selectedItem['description']) ?></p>
                
                <a href="product_page.php?slug=<?= sanitize($selectedItem['product_slug']) ?>" id="hero-download-button" class="submit-button">
                    Ver Produto
                </a>
            </div>
        <?php else: ?>
            <div id="hero-banner" style="background-image: url('https://placehold.co/1600x900/0a0f1e/E8C468?text=VERSALLES+RPG');"></div>
            <div class="hero-content">
                <h1 id="hero-title">Bem-vindo à sua Estante</h1>
                <p id="hero-description">Seus produtos comprados aparecerão aqui. Visite o Mercado para começar sua coleção.</p>
                <a href="store.php" id="hero-download-button" class="submit-button">
                    Ir para o Mercado
                </a>
            </div>
        <?php endif; ?>
    </main>

</div>

<?php
// --- 4. INCLUIR O FOOTER ---
// O footer carregará o 'my_library.js' automaticamente
require_once 'core/footer.php';
?>