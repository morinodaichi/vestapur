/* ==========================================================================
   VERSALLES RPG - PROFILE EDITOR ENGINE (v2)
   FILOSOFIA: "EDIÇÃO VISUAL E INSTANTÂNEA"
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {

    // --- 1. SELEÇÃO DOS ELEMENTOS DO EDITOR ---
    const editForm = document.querySelector('#profile-edit-form');
    if (!editForm) {
        // Se o formulário de edição não estiver na página, não faz nada.
        // Isso permite que o script seja carregado em todas as páginas sem causar erros.
        return;
    }
    
    console.log('Versalles Profile Editor: Online.');

    // Elementos de pré-visualização
    const avatarPreview = document.querySelector('#avatar-preview');
    const bannerPreview = document.querySelector('#banner-preview');
    const backgroundPreviewTarget = document.body; // A pré-visualização do fundo é o próprio body

    // Inputs de arquivo
    const avatarInput = document.querySelector('#avatar-input');
    const bannerInput = document.querySelector('#banner-input');
    const backgroundInput = document.querySelector('#background-input');

    // Botão de salvar
    const saveButton = editForm.querySelector('button[type="submit"]');
    const originalButtonText = saveButton.textContent;


    // --- 2. LÓGICA DE PRÉ-VISUALIZAÇÃO DE IMAGEM (PREVIEW) ---

    /**
     * Uma função reutilizável que lê um arquivo de imagem e atualiza um elemento do DOM.
     * @param {HTMLInputElement} input - O input do tipo 'file' que foi alterado.
     * @param {HTMLElement} previewElement - O elemento que mostrará a pré-visualização.
     * @param {'image' | 'background'} type - Define se a preview é para uma tag <img> ou um background-image.
     */
    const handleImagePreview = (input, previewElement, type) => {
        const file = input.files[0];
        if (!file) return;

        // Validação de segurança e UX: tamanho e tipo do arquivo.
        const maxSizeMB = 5;
        if (file.size > maxSizeMB * 1024 * 1024) {
            alert(`O arquivo é muito grande! O máximo permitido é de ${maxSizeMB}MB.`);
            input.value = ''; // Limpa o input
            return;
        }
        if (!file.type.startsWith('image/')) {
            alert('Por favor, selecione um arquivo de imagem válido.');
            input.value = '';
            return;
        }

        // Usa a API FileReader para criar uma preview local sem upload.
        const reader = new FileReader();
        reader.onload = (e) => {
            if (type === 'image') {
                previewElement.src = e.target.result;
            } else if (type === 'background') {
                previewElement.style.backgroundImage = `url(${e.target.result})`;
            }
        };
        reader.readAsDataURL(file);
    };

    // Adiciona os listeners aos inputs de arquivo
    if (avatarInput && avatarPreview) {
        avatarInput.addEventListener('change', () => handleImagePreview(avatarInput, avatarPreview, 'image'));
    }
    if (bannerInput && bannerPreview) {
        bannerInput.addEventListener('change', () => handleImagePreview(bannerInput, bannerPreview, 'background'));
    }
    if (backgroundInput) {
        backgroundInput.addEventListener('change', () => handleImagePreview(backgroundInput, backgroundPreviewTarget, 'background'));
    }


    // --- 3. LÓGICA DE ENVIO DO FORMULÁRIO (SALVAR ALTERAÇÕES) ---
    editForm.addEventListener('submit', async (e) => {
        e.preventDefault(); // Impede o envio tradicional da página

        // Feedback visual para o usuário
        saveButton.disabled = true;
        saveButton.textContent = 'Salvando Alterações...';

        // Usa FormData para empacotar todos os dados do formulário, incluindo os arquivos de imagem.
        const formData = new FormData(editForm);

        try {
            // Envia todos os dados de uma vez para o nosso script PHP de API.
            const response = await fetch('api/profile_update.php', {
                method: 'POST',
                body: formData
                // Não é necessário definir 'Content-Type', o navegador faz isso por nós com FormData.
            });

            if (!response.ok) {
                throw new Error(`O servidor respondeu com o status: ${response.status}`);
            }

            const result = await response.json();

            if (result.status === 'success') {
                // SUCESSO!
                // TODO: Substituir este alert por uma notificação "toast" elegante.
                alert('Perfil atualizado com sucesso!');
                // Opcional: redirecionar para a página de perfil visualização.
                window.location.href = `profile.php?user=${result.username}`;
            } else {
                // Erro vindo do nosso back-end.
                throw new Error(result.message);
            }

        } catch (error) {
            console.error('Falha ao atualizar o perfil:', error);
            // ERRO!
            // TODO: Substituir este alert por uma notificação "toast" de erro.
            alert(`Não foi possível salvar as alterações: ${error.message}`);
        } finally {
            // Independentemente de sucesso ou falha, reativa o botão.
            saveButton.disabled = false;
            saveButton.textContent = originalButtonText;
        }
    });

});