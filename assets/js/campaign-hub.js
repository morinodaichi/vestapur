// assets/js/campaign-hub.js
document.addEventListener('DOMContentLoaded', () => {
    const tabLinks = document.querySelectorAll('.hub-tab-link');
    const tabPanes = document.querySelectorAll('.hub-content-pane');

    // Se não houver abas na página, não faz nada.
    if (!tabLinks.length) return;

    // Define a aba ativa com base no Hash da URL (ex: #tab-players)
    const activateTab = (targetId) => {
        tabLinks.forEach(link => {
            if (link.hash === targetId) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });

        tabPanes.forEach(pane => {
            if (pane.id === targetId.substring(1)) {
                pane.classList.add('active');
            } else {
                pane.classList.remove('active');
            }
        });
    };

    // Verifica se a URL já tem um hash
    const currentHash = window.location.hash;
    if (currentHash) {
        activateTab(currentHash);
    } else {
        // Ativa a primeira aba por padrão
        activateTab(tabLinks[0].hash);
    }

    // Adiciona o listener de clique
    tabLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault(); // Impede o "pulo" da página
            const targetId = link.hash;
            activateTab(targetId);
            // Atualiza a URL sem recarregar a página
            history.pushState(null, null, targetId);
        });
    });
});