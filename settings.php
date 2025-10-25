<?php
// ==========================================================================
// VERSALLES RPG - A SALA DO ARQUITETO (Configurações) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
// Define o título da página *antes* de chamar o header.
$pageTitle = 'Editar Identidade do Aventureiro';

// Carrega o header, que já executa o auth_guard e nos dá $currentUser.
require_once 'core/header.php';

// (Lembre-se: $currentUser já está disponível graças ao header.php)

// --- 2. PREPARAÇÃO DOS DADOS ATUAIS PARA O FORMULÁRIO ---
// Sanitizamos os dados para exibi-los com segurança nos campos do formulário.
$currentBio = sanitize($currentUser['bio'] ?? '');
$currentClan = sanitize($currentUser['clan'] ?? '');
$currentGenre = sanitize($currentUser['genre'] ?? '');

// Define as URLs de preview, usando padrões se estiverem vazias.
$avatarPreviewUrl = !empty($currentUser['avatar_url'])
    ? "uploads/avatars/" . sanitize($currentUser['avatar_url'])
    : "assets/img/default-avatar.png";

$bannerPreviewUrl = !empty($currentUser['banner_url'])
    ? "uploads/profile_banners/" . sanitize($currentUser['banner_url'])
    : "https://placehold.co/1200x350/0a0f1e/4a5568?text=PREVIEW+DO+BANNER";

$backgroundPreviewUrl = !empty($currentUser['background_url'])
    ? "uploads/profile_backgrounds/" . sanitize($currentUser['background_url'])
    : ""; // Vazio para que o CSS do gradiente apareça

?>

<div class="settings-container">
    <div class="settings-header">
        <h1 class="settings-title">Forjar Identidade</h1>
        <p class="settings-subtitle">Molde como o universo de Versalles vê você.</p>
    </div>

    <form id="profile-edit-form" class="settings-form-grid" enctype="multipart/form-data">
        
        <div class="settings-widget">
            <div class="widget-header"><h2>Lenda e Afiliações</h2></div>
            <div class="widget-body">
                
                <div class="form-group">
                    <textarea id="bio" name="bio" rows="8" placeholder="Escreva aqui sua história, suas conquistas, seus medos..."><?= $currentBio ?></textarea>
                    <label for="bio">Sua Lenda (Biografia)</label>
                </div>

                <div class="form-group select-group">
                    <label for="clan">Seu Clã</label>
                    <select id="clan" name="clan">
                        <option value="" <?= empty($currentClan) ? 'selected' : '' ?>>Sem Afiliação</option>
                        <option value="Triskelion" <?= $currentClan === 'Triskelion' ? 'selected' : '' ?>>Triskelion</option>
                        <option value="Versalles" <?= $currentClan === 'Versalles' ? 'selected' : '' ?>>Versalles</option>
                        <option value="Targaryen" <?= $currentClan === 'Targaryen' ? 'selected' : '' ?>>Casa Targaryen</option>
                    </select>
                </div>

                <div class="form-group select-group">
                    <label for="genre">Seu Gênero de Jogo Favorito</label>
                    <select id="genre" name="genre">
                        <option value="" <?= empty($currentGenre) ? 'selected' : '' ?>>Indefinido</option>
                        <option value="Horror" <?= $currentGenre === 'Horror' ? 'selected' : '' ?>>Horror</option>
                        <option value="Investigação" <?= $currentGenre === 'Investigação' ? 'selected' : '' ?>>Investigação</option>
                        <option value="Medieval" <?= $currentGenre === 'Medieval' ? 'selected' : '' ?>>Medieval</option>
                        <option value="Sci-Fi" <?= $currentGenre === 'Sci-Fi' ? 'selected' : '' ?>>Sci-Fi</option>
                        <option value="Cyberpunk" <?= $currentGenre === 'Cyberpunk' ? 'selected' : '' ?>>Cyberpunk</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="settings-widget">
            <div class="widget-header"><h2>Aparência do Perfil</h2></div>
            <div class="widget-body">
                
                <div class="form-group upload-group">
                    <label>Avatar (Sua Face)</label>
                    <img id="avatar-preview" src="<?= $avatarPreviewUrl ?>" alt="Preview do Avatar" class="avatar-preview">
                    <input type="file" id="avatar-input" name="avatar_input" class="file-input" accept="image/*">
                    <label for="avatar-input" class="file-input-label">Mudar Avatar</label>
                </div>

                <div class="form-group upload-group">
                    <label>Banner do Perfil (Seu Estandarte)</label>
                    <div id="banner-preview" class="banner-preview" style="background-image: url('<?= $bannerPreviewUrl ?>');"></div>
                    <input type="file" id="banner-input" name="banner_input" class="file-input" accept="image/*">
                    <label for="banner-input" class="file-input-label">Mudar Banner</label>
                </div>

                <div class="form-group upload-group">
                    <label>Fundo do Perfil (Seu Domínio)</label>
                    <div class="background-preview-info">
                        <span>Preview ao vivo. A imagem será aplicada ao fundo da página.</span>
                    </div>
                    <input type="file" id="background-input" name="background_input" class="file-input" accept="image/*">
                    <label for="background-input" class="file-input-label">Mudar Fundo</label>
                </div>
            </div>
        </div>

        <div class="settings-save-bar">
            <button type="submit" class="submit-button">Salvar Alterações</button>
        </div>
        
    </form>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
// O footer carregará automaticamente o 'profile-editor.js' por causa da nossa lógica de nomes.
require_once 'core/footer.php';
?>