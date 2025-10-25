/* ==========================================================================
   VERSALLES RPG - CAMPAIGN CREATE ENGINE (v2)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {

    const createForm = document.querySelector('#campaign-create-form');
    if (!createForm) return; // Só executa se o formulário estiver na página

    const saveButton = createForm.querySelector('button[type="submit"]');
    const originalButtonText = saveButton.textContent;

    // --- LÓGICA DE PRÉ-VISUALIZAÇÃO DO BANNER ---
    const bannerInput = document.querySelector('#preview-image-input');
    const bannerPreviewContainer = document.querySelector('#image-preview-container');
    const bannerPreviewElement = document.querySelector('#image-preview-element');
    const bannerPlaceholderText = document.querySelector('.preview-placeholder-text');

    // Ativa o clique no input ao clicar na caixa de preview
    bannerPreviewContainer.addEventListener('click', () => {
        bannerInput.click();
    });

    bannerInput.addEventListener('change', () => {
        const file = bannerInput.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                bannerPreviewElement.src = e.target.result;
                bannerPreviewElement.style.display = 'block';
                bannerPlaceholderText.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });


    // --- LÓGICA DE ENVIO DO FORMULÁRIO (SUBMIT) ---
    createForm.addEventListener('submit', async (e) => {
        e.preventDefault(); // Impede o envio tradicional

        // Feedback visual
        saveButton.disabled = true;
        saveButton.textContent = 'Forjando...';

        // Coleta todos os dados do formulário, incluindo o arquivo
        const formData = new FormData(createForm);

        try {
            // Envia os dados para a nossa API
            const response = await fetch('api/create_campaign.php', {
                method: 'POST',
                body: formData
            });

            if (!response.ok) {
                throw new Error(`O servidor respondeu com o status: ${response.status}`);
            }

            const result = await response.json();

            if (result.status === 'success') {
                // SUCESSO!
                alert('Crônica forjada com sucesso!');
                
                // Redireciona o usuário para o Hub da crônica recém-criada
                // A "utilização épica" começa aqui!
                window.location.href = `campaign-hub.php?id=${result.data.id}`;

            } else {
                // Erro vindo do nosso back-end
                throw new Error(result.message);
            }

        } catch (error) {
            console.error('Falha ao forjar a crônica:', error);
            alert(`Não foi possível forjar a crônica: ${error.message}`);
            
            // Restaura o botão
            saveButton.disabled = false;
            saveButton.textContent = originalButtonText;
        }
    });
});