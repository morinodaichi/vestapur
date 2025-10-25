<?php
// ==========================================================================
// VERSALLES RPG - HEADER MESTRE E NÚCLEO DA APLICAÇÃO (v2.1 - Corrigido)
// FILOSOFIA: "A FUNDAÇÃO DE TODA EXPERIÊNCIA"
// ==========================================================================

// --- 1. CARREGAMENTO DO NÚCLEO E SEGURANÇA ---
// O header agora é autossuficiente. Ele carrega o bootstrap
// que inicia a sessão, conecta ao DB e carrega as funções.
require_once __DIR__ . '/bootstrap.php';
// require_once __DIR__ . '/i18n.php';        // (Descomente quando for implementar os idiomas)

// --- 2. PREPARAÇÃO DOS DADOS DA PÁGINA E DO USUÁRIO ---
$isLoggedIn = is_logged_in(); // Verifica o status do login
$currentUser = null;
$avatarUrl = 'assets/img/default-avatar.png'; // Avatar padrão para visitantes

if ($isLoggedIn) {
    // Se está logado, busca os dados do usuário.
    $currentUser = getUserData($pdo, $_SESSION['user_id']);

    // Medida de segurança: se o usuário da sessão não existe mais no DB, força o logout.
    if (!$currentUser) {
        redirect('logout.php');
    }

    // Define o avatar a ser exibido, usando um padrão se necessário.
    $avatarUrl = !empty($currentUser['avatar_url'])
        ? 'uploads/avatars/' . sanitize($currentUser['avatar_url'])
        : 'assets/img/default-avatar.png';
}

// Variáveis dinâmicas que podem ser definidas ANTES de incluir o header nas páginas.
// Isso permite que cada página tenha seu próprio título e classes de corpo.
$pageTitle = $pageTitle ?? 'Versalles RPG'; // Título padrão
$bodyClasses = $bodyClasses ?? ''; // Classes de corpo extras

// Pega o nome do arquivo atual (ex: 'profile') para lógicas condicionais.
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

// ==========================================================================
// 3. RENDERIZAÇÃO DO HTML
// ==========================================================================
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="assets/img/favicon.png" type="image/png">
    <title><?= sanitize($pageTitle) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Cinzel:wght@700&family=Poppins:wght@200;400;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
    <?php
    // Carrega um CSS específico para a página, se ele existir.
    // Ex: Carregará 'profile.css' na página 'profile.php'.
    if (file_exists("assets/css/{$currentPage}.css")) {
        echo "<link rel='stylesheet' href='assets/css/{$currentPage}.css'>";
    }
    // Incluir CSS para as novas páginas
    if ($currentPage === 'ogl') {
        echo "<link rel='stylesheet' href='assets/css/ogl.css'>";
    } elseif ($currentPage === 'updates') {
        echo "<link rel='stylesheet' href='assets/css/updates.css'>";
    } elseif ($currentPage === 'library') {
        // Corrigido: O CSS correto é 'official-library.css' para 'library.php'
        if (file_exists("assets/css/official-library.css")) {
             echo "<link rel='stylesheet' href='assets/css/official-library.css'>";
        }
    }
    ?>
</head>
<body class="<?= sanitize($currentPage) ?>-page <?= sanitize($bodyClasses) ?>">

    <header id="main-header">
        <div class="header-container">
            
            <a href="home.php" class="header-logo">
                <img src="assets/img/logo-versalles.png" alt="Versalles RPG Logo">
            </a>

            <nav id="main-nav" class="main-navigation">
                <a href="campaigns.php">Crônicas</a>
                <a href="ogl.php">Jogo Aberto OGL</a>
                <a href="updates.php">Updates</a>
                <a href="library.php">Biblioteca Oficial</a>
                <a href="my_library.php">Minha Estante</a>
                <a href="store.php">Mercado</a>
                <a href="workshop.php">Oficina</a>
                <a href="lfg.php">Taverna</a>
            </nav>

            <?php if ($isLoggedIn && $currentUser): // Só exibe o menu do usuário se ele estiver logado ?>
                <div class="header-user-menu">
                    <button id="user-menu-button" class="user-avatar-button">
                        <img src="<?= $avatarUrl ?>" alt="Avatar de <?= sanitize($currentUser['username']) ?>">
                    </button>

                    <div id="user-menu-dropdown" class="user-dropdown-menu">
                        <div class="dropdown-user-info">
                            <strong><?= sanitize($currentUser['username']) ?></strong>
                            <span>Nível 1 Aventureiro</span>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="profile.php?user=<?= sanitize($currentUser['username']) ?>">Meu Perfil</a>
                        <a href="settings.php">Configurações</a>
                        <div class="dropdown-divider"></div>
                        <a href="logout.php" class="logout-link">Sair do Universo</a>
                    </div>
                </div>
            <?php endif; // Se não estiver logado, simplesmente não mostra o menu ?>
            
            <button id="mobile-menu-button" class="mobile-menu-toggle">☰</button>
        </div>
    </header>

    <main class="site-content">