/* ==========================================================================
   VERSALLES RPG - WORKSHOP.JS (Controle das Abas)
   ========================================================================== */
document.addEventListener('DOMContentLoaded', () => {
    const tabLinks = document.querySelectorAll('.workshop-tab-link');
    const tabPanes = document.querySelectorAll('.workshop-content-pane');

    if (!tabLinks.length || !tabPanes.length) return; // Sai se não houver abas

    // Função para ativar a aba correta
    const activateTab = (targetId) => {
        tabLinks.forEach(link => {
            if (link.hash === targetId) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });

        tabPanes.forEach(pane => {
            // Compara o ID do painel com o hash do link (removendo o '#')
            if (pane.id === targetId.substring(1)) { 
                pane.classList.add('active');
            } else {
                pane.classList.remove('active');
            }
        });
    };

    // Verifica se a URL já tem um hash (#tab-discussions, por exemplo)
    const currentHash = window.location.hash;
    if (currentHash && document.querySelector(currentHash)) {
        activateTab(currentHash);
    } else {
        // Ativa a primeira aba ('#tab-items') por padrão
        activateTab(tabLinks[0].hash);
    }

    // Adiciona o listener de clique para mudar de aba
    tabLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault(); // Impede o "pulo" da página
            const targetId = link.hash;
            activateTab(targetId);
            // Atualiza a URL sem recarregar (bom para links compartilháveis)
            history.pushState(null, null, targetId); 
        });
    });
});