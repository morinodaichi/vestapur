<?php
// ==========================================================================
// VERSALLES RPG - A FORJA DE CRÔNICAS (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Forjar Nova Crônica';
require_once 'core/header.php'; // Carrega o header, que executa o auth_guard

?>

<div class="upload-container">
    <header class="page-header">
        <h1 class="page-title">Forjar uma Crônica</h1>
        <p class="page-subtitle">Molde o mundo da sua próxima grande aventura.</p>
    </header>

    <form id="campaign-create-form" class="upload-form-grid" enctype="multipart/form-data">
        
        <div class="upload-widget">
            <div class="widget-header"><h2>Arquivos e Configurações</h2></div>
            <div class="widget-body">
                
                <div class="form-group upload-group">
                    <label>Banner da Crônica (Opcional)</label>
                    <p class="upload-instructions">A imagem que seus jogadores verão. Recomendado: 16:9, máx 5MB.</p>
                    <div id="image-preview-container" class="upload-preview-box">
                        <img id="image-preview-element" src="#" alt="Preview da Imagem" style="display: none;">
                        <span class="preview-placeholder-text">Clique para selecionar</span>
                    </div>
                    <input type="file" id="preview-image-input" name="banner_image" class="file-input" accept="image/*">
                </div>

                <div class="form-group">
                    <input type="text" id="next_session" name="next_session">
                    <label for="next_session">Próxima Sessão (Ex: Sábados, 20h)</label>
                </div>

                <div class="select-group">
                    <label for="status" style="font-size: 0.9rem; color: var(--gray-whisper);">Status da Crônica</label>
                    <select id="status" name="status" required>
                        <option value="Recrutando" selected>Recrutando (Visível na Taverna)</option>
                        <option value="Privada">Privada (Apenas para convidados)</option>
                        <option value="Pausada">Pausada</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="upload-widget">
            <div class="widget-header"><h2>Detalhes da Crônica</h2></div>
            <div class="widget-body">

                <div class="form-group">
                    <input type="text" id="title" name="title" required>
                    <label for="title">Título da Crônica</label>
                </div>
                
                <div class="form-group">
                    <input type="text" id="system" name="system" required>
                    <label for="system">Sistema de Regras (Ex: Versalles, D&D 5e)</label>
                </div>

                <div class="form-group">
                    <textarea id="description" name="description" rows="10" placeholder=" " required></textarea>
                    <label for="description">Descrição da Crônica (Sinopse)</label>
                </div>
            </div>
        </div>

        <div class="upload-save-bar">
            <button type="submit" class="submit-button">Forjar Crônica</button>
        </div>
        
    </form>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
// O footer carregará o 'campaign-create.js' automaticamente.
require_once 'core/footer.php';
?>