/* ==========================================================================
   VERSALLES RPG - MY_LIBRARY.JS (Interatividade da Biblioteca Steam)
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {

    const gameListItems = document.querySelectorAll('.game-list-item');
    
    // Elementos do Hero que vamos atualizar
    const heroBanner = document.querySelector('#hero-banner');
    const heroTitle = document.querySelector('#hero-title');
    const heroDescription = document.querySelector('#hero-description');
    const heroButton = document.querySelector('#hero-download-button');
    
    // Elemento de busca
    const searchInput = document.querySelector('#library-search');

    // Função para atualizar o painel principal
    function updateHeroPanel(clickedItem) {
        // 1. Pega os dados do item clicado
        const title = clickedItem.dataset.title;
        const description = clickedItem.dataset.description;
        const bannerUrl = clickedItem.dataset.banner;
        const downloadLink = clickedItem.dataset.download;

        // 2. Atualiza os elementos do Hero
        if (heroBanner) heroBanner.style.backgroundImage = `url('${bannerUrl}')`;
        if (heroTitle) heroTitle.textContent = title;
        if (heroDescription) heroDescription.textContent = description;
        if (heroButton) {
            heroButton.href = downloadLink;
            heroButton.textContent = 'Ver Produto'; // ou 'Baixar Agora'
        }

        // 3. Atualiza a classe 'active'
        gameListItems.forEach(item => item.classList.remove('active'));
        clickedItem.classList.add('active');
    }

    // Adiciona o listener de clique para cada item na lista
    gameListItems.forEach(item => {
        // Só adiciona o clique se não for a mensagem de "vazio"
        if (item.dataset.title) {
            item.addEventListener('click', () => {
                updateHeroPanel(item);
            });
        }
    });

    // Adiciona o listener de busca (filtro)
    if (searchInput) {
        searchInput.addEventListener('keyup', () => {
            const filter = searchInput.value.toLowerCase();
            
            gameListItems.forEach(item => {
                const title = item.textContent.toLowerCase();
                if (title.includes(filter)) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    }

});