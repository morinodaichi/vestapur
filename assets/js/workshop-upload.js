/* ==========================================================================
   VERSALLES RPG - WORKSHOP UPLOAD ENGINE (v3)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {

    const uploadForm = document.querySelector('#workshop-upload-form');
    if (!uploadForm) return; // Só executa se o formulário estiver na página

    const saveButton = uploadForm.querySelector('button[type="submit"]');
    const originalButtonText = saveButton.textContent;

    // --- LÓGICA DE PRÉ-VISUALIZAÇÃO DA IMAGEM ---
    const imageInput = document.querySelector('#preview-image-input');
    const imagePreviewContainer = document.querySelector('#image-preview-container');
    const imagePreviewElement = document.querySelector('#image-preview-element');
    const imagePlaceholderText = document.querySelector('.preview-placeholder-text');

    // Ativa o clique no input ao clicar na caixa de preview
    if (imagePreviewContainer) {
        imagePreviewContainer.addEventListener('click', () => {
            imageInput.click();
        });
    }

    if (imageInput) {
        imageInput.addEventListener('change', () => {
            const file = imageInput.files[0];
            if (file) {
                 // Validação simples de tamanho (5MB)
                 if (file.size > 5 * 1024 * 1024) {
                    alert('A imagem de capa não pode exceder 5MB.');
                    imageInput.value = ''; // Limpa o input
                    imagePreviewElement.style.display = 'none';
                    imagePlaceholderText.style.display = 'block';
                    return;
                }

                const reader = new FileReader();
                reader.onload = (e) => {
                    imagePreviewElement.src = e.target.result;
                    imagePreviewElement.style.display = 'block';
                    imagePlaceholderText.style.display = 'none';
                };
                reader.readAsDataURL(file);
            } else {
                // Se nenhum arquivo for selecionado (ou cancelado)
                imagePreviewElement.style.display = 'none';
                imagePlaceholderText.style.display = 'block';
            }
        });
    }


    // --- LÓGICA PARA MOSTRAR NOME DO ARQUIVO PRINCIPAL ---
    const fileInput = document.querySelector('#item-file-input');
    const fileInfoText = document.querySelector('#file-info');

    if (fileInput && fileInfoText) {
        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                const file = fileInput.files[0];
                 // Validação simples de tamanho (50MB) - ajuste se necessário
                 if (file.size > 50 * 1024 * 1024) {
                    alert('O arquivo principal não pode exceder 50MB.');
                    fileInput.value = ''; // Limpa o input
                    fileInfoText.textContent = 'Nenhum arquivo selecionado';
                    return;
                }
                fileInfoText.textContent = file.name;
            } else {
                fileInfoText.textContent = 'Nenhum arquivo selecionado';
            }
        });
    }


    // --- LÓGICA DE ENVIO DO FORMULÁRIO (SUBMIT) ---
    uploadForm.addEventListener('submit', async (e) => {
        e.preventDefault(); // Impede o envio tradicional

        // Feedback visual
        saveButton.disabled = true;
        saveButton.textContent = 'Publicando...';

        // Coleta todos os dados do formulário, incluindo os arquivos
        const formData = new FormData(uploadForm);

        try {
            // Envia os dados para a nossa API (que ainda precisa ser criada!)
            // !! IMPORTANTE: Crie o arquivo 'api/workshop_upload.php' para processar isso !!
            const response = await fetch('api/workshop_upload.php', {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                 // Tenta ler a mensagem de erro do JSON, se houver
                 let errorMsg = `O servidor respondeu com o status: ${response.status}`;
                 try {
                     const errorResult = await response.json();
                     if(errorResult.message) errorMsg = errorResult.message;
                 } catch(jsonError) {
                     // Ignora se a resposta não for JSON
                 }
                 throw new Error(errorMsg);
            }

            const result = await response.json();

            if (result.status === 'success') {
                // SUCESSO!
                alert('Sua criação foi enviada para análise! Ela aparecerá na Oficina após a aprovação.');

                // Redireciona o usuário para a página da Oficina
                window.location.href = `workshop.php#tab-items`; // Vai direto para a aba de itens

            } else {
                // Erro vindo do nosso back-end
                throw new Error(result.message || 'Ocorreu um erro desconhecido no servidor.');
            }

        } catch (error) {
            console.error('Falha ao publicar na Oficina:', error);
            alert(`Não foi possível publicar sua criação: ${error.message}`);

            // Restaura o botão
            saveButton.disabled = false;
            saveButton.textContent = originalButtonText;
        }
    });
});