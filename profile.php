<?php
// ==========================================================================
// VERSALLES RPG - A IDENTIDADE DO AVENTUREIRO (v2)
// ==========================================================================

// --- 1. BOOTSTRAP: CARREGAR O NÚCLEO ---
// CORREÇÃO: Trocamos as duas linhas por UMA.
// O bootstrap.php agora carrega TUDO: sessão, funções e a conexão $pdo.
require_once 'core/bootstrap.php';

// --- 2. LÓGICA DE DADOS: QUEM ESTAMOS VENDO? ---
// Pega o nome de usuário da URL amigável (definida no .htaccess)
$username = $_GET['user'] ?? null;

if (empty($username)) {
    // Se nenhum usuário for especificado, podemos redirecionar ou mostrar um erro.
    // Por agora, vamos mostrar um erro 404.
    http_response_code(404);
    $pageTitle = 'Perfil Não Encontrado';
    // Precisamos incluir o header.php CORRIGIDO aqui para exibir a página de erro.
    require_once 'core/header.php';
    echo '<div style="text-align: center; padding: 5rem; font-family: var(--font-title); font-size: 1.5rem;">O aventureiro que você procura não foi encontrado nos anais.</div>';
    require_once 'core/footer.php';
    exit();
}

// Busca os dados do usuário especificado na URL.
// Esta função agora funcionará, pois $pdo foi definido no bootstrap.php
$profileUser = getUserData($pdo, $username, 'username');

// --- 3. LÓGICA DE DADOS: O AVENTUREIRO EXISTE? ---
if (!$profileUser) {
    // O usuário não foi encontrado no banco de dados.
    http_response_code(404);
    $pageTitle = 'Perfil Não Encontrado';
    // Precisamos incluir o header.php CORRIGIDO aqui.
    require_once 'core/header.php';
    echo '<div style="text-align: center; padding: 5rem; font-family: var(--font-title); font-size: 1.5rem;">O aventureiro "' . sanitize($username) . '" não foi encontrado.</div>';
    require_once 'core/footer.php';
    exit();
}

// --- 4. PREPARAÇÃO DOS DADOS PARA EXIBIÇÃO ---

// Sanitize todos os dados antes de exibi-los
$profileUsername = sanitize($profileUser['username']);
$profileBio = $profileUser['bio'] ? nl2br(sanitize($profileUser['bio'])) : 'Este aventureiro ainda não escreveu sua lenda...';
$profileClan = sanitize($profileUser['clan']);
$profileGenre = sanitize($profileUser['genre']);

// Prepara as URLs das imagens, usando padrões se estiverem vazias.
$bannerUrl = !empty($profileUser['banner_url'])
    ? "uploads/profile_banners/" . sanitize($profileUser['banner_url'])
    : "https://placehold.co/1200x350/0a0f1e/4a5568"; // Placeholder para um banner padrão

$avatarUrl = !empty($profileUser['avatar_url'])
    ? "uploads/avatars/" . sanitize($profileUser['avatar_url'])
    : "assets/img/default-avatar.png";

$backgroundUrl = !empty($profileUser['background_url'])
    ? "uploads/profile_backgrounds/" . sanitize($profileUser['background_url'])
    : ""; // Se vazio, o CSS padrão (gradiente) será usado.

// Verifica se o visitante logado é o dono deste perfil.
// isUserLoggedIn() também foi carregada pelo bootstrap.php
$isOwner = (is_logged_in() && isset($_SESSION['user_id']) && $_SESSION['user_id'] === $profileUser['id']);


// --- 5. CONFIGURAÇÃO DINÂMICA DA PÁGINA (PARA O HEADER) ---
$pageTitle = "Perfil de $profileUsername";
$bodyClasses = 'profile-page'; // Informa ao header para adicionar esta classe ao <body>

// --- 6. INCLUIR O HEADER ---
// Agora o header.php (corrigido) será incluído
require_once 'core/header.php';

?>

<?php
// --- 7. INJEÇÃO DE ESTILO DINÂMICO ---
// Esta é a mágica que aplica o fundo customizado do usuário.
// Isso é feito *depois* do header.php para sobrescrever o CSS padrão.
if ($backgroundUrl):
?>
<style>
    body.profile-page {
        background-image: url('<?= $backgroundUrl ?>');
        background-size: cover;
        background-position: center center;
        background-attachment: fixed;
    }
</style>
<?php endif; ?>


<div class="profile-container">
    
    <header class="profile-header">
        <div class="profile-banner" style="background-image: url('<?= $bannerUrl ?>');"></div>
        
        <div class="profile-user-info">
            <img src="<?= $avatarUrl ?>" alt="Avatar de <?= $profileUsername ?>" class="profile-avatar">
            
            <div class="profile-info-text">
                <h1 class="profile-nickname"><?= $profileUsername ?></h1>
                <p class="profile-unique-id">@<?= $profileUsername ?></p>
                
                <div class="profile-tags">
                    <?php if ($profileClan): ?>
                        <span class="clan-tag">
                            <?php
                            // Lógica para usar a imagem .svg se existir, senão .png
                            $clanIconPath = "assets/img/clan-" . strtolower($profileClan) . ".svg";
                            if (!file_exists($clanIconPath)) {
                                $clanIconPath = "assets/img/clan-" . strtolower($profileClan) . ".png"; // Fallback para .png
                            }
                            ?>
                            <img src="<?= $clanIconPath ?>" alt="<?= $profileClan ?> Clan Emblem">
                            <?= $profileClan ?>
                        </span>
                    <?php endif; ?>
                    <?php if ($profileGenre): ?>
                        <span class="genre-tag"><?= $profileGenre ?></span>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if ($isOwner): ?>
                <a href="settings.php" class="profile-edit-button">Editar Perfil</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="profile-content-grid">
        
        <div class="profile-main-col">
            
            <div class="profile-widget">
                <div class="widget-header"><h2>Lenda do Aventureiro</h2></div>
                <div class="widget-body bio-content">
                    <p><?= $profileBio ?></p>
                </div>
            </div>

            <div class="profile-widget">
                <div class="widget-header"><h2>Pódio de Sistemas</h2></div>
                <div class="widget-body">
                    <div class="pinnacle-grid">
                        <div class="system-card"><img src="https://placehold.co/300x400/0a0f1e/E8C468?text=Sistema+1" alt="Sistema 1"></div>
                        <div class="system-card"><img src="https://placehold.co/300x400/0a0f1e/E8C468?text=Sistema+2" alt="Sistema 2"></div>
                        <div class="system-card"><img src="https://placehold.co/300x400/0a0f1e/E8C468?text=Sistema+3" alt="Sistema 3"></div>
                    </div>
                </div>
            </div>

        </div>

        <div class="profile-side-col">
            
            <div class="profile-widget">
                <div class="widget-header"><h2>Estante de Conquistas</h2></div>
                <div class="widget-body">
                    <div class="trophy-grid">
                        <?php for ($i = 0; $i < 12; $i++): ?>
                            <img src="https://placehold.co/100x100/4a5568/E8C468?text=Troféu" alt="Conquista" class="trophy-icon">
                        <?php endfor; ?>
                    </div>
                </div>
            </div>

            <div class="profile-widget">
                <div class="widget-header"><h2>Companheiros (32)</h2></div>
                <div class="widget-body">
                    <p style="font-weight: 200; text-align: center;">Em breve: A lista de companheiros de aventura.</p>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
// --- 9. INCLUIR O FOOTER ---
require_once 'core/footer.php';
?>