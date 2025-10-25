/* ==========================================================================
   VERSALLES RPG - MAIN INTERACTION ENGINE (v2.1 - Menu Mobile Ativado)
   FILOSOFIA: "ANIMAÇÕES COM PROPÓSITO"
   ========================================================================== */

// Aguarda o DOM estar completamente carregado para executar os scripts.
document.addEventListener('DOMContentLoaded', () => {

    console.log('Versalles Interaction Engine: Online.');

    // --- 1. LÓGICA DO HEADER DINÂMICO ---
    // Faz o header reagir ao scroll do usuário, tornando-o mais compacto
    // e com fundo sólido para manter a legibilidade do menu.
    const mainHeader = document.querySelector('#main-header');

    if (mainHeader) {
        const scrollThreshold = 50; // Distância em pixels para ativar o efeito

        // Função que verifica e aplica a classe ao header
        const handleHeaderScroll = () => {
            if (window.scrollY > scrollThreshold) {
                mainHeader.classList.add('scrolled');
            } else {
                mainHeader.classList.remove('scrolled');
            }
        };

        // Adiciona o listener ao evento de scroll da página
        window.addEventListener('scroll', handleHeaderScroll);
        
        // Executa uma vez no carregamento caso a página já esteja com scroll
        handleHeaderScroll(); 
    }


    // --- 2. LÓGICA DO MENU DE PERFIL (DROPDOWN) ---
    // Controla a exibição do menu dropdown do usuário de forma intuitiva.
    const userMenuButton = document.querySelector('#user-menu-button');
    const userMenuDropdown = document.querySelector('#user-menu-dropdown');

    if (userMenuButton && userMenuDropdown) {
        // Ao clicar no avatar do usuário...
        userMenuButton.addEventListener('click', (event) => {
            // Impede que o clique se propague para o 'document', o que fecharia o menu instantaneamente.
            event.stopPropagation();
            // Alterna a classe 'active' para mostrar ou esconder o menu com animação.
            userMenuDropdown.classList.toggle('active');
        });

        // Adiciona um listener global para fechar o menu se o usuário clicar em qualquer outro lugar.
        document.addEventListener('click', (event) => {
            // Se o menu estiver ativo E o clique não foi dentro do menu OU no botão que o abre...
            if (userMenuDropdown.classList.contains('active') && !userMenuDropdown.contains(event.target) && event.target !== userMenuButton && !userMenuButton.contains(event.target) ) {
                userMenuDropdown.classList.remove('active');
            }
        });
    }


    // --- 3. LÓGICA DO MENU MOBILE (HAMBURGER) ---
    const mobileMenuButton = document.querySelector('#mobile-menu-button');
    // IMPORTANTE: Selecionamos o <nav> usando seu ID e classe para garantir especificidade
    const mainNav = document.querySelector('#main-nav.main-navigation'); 

    if (mobileMenuButton && mainNav) {
        mobileMenuButton.addEventListener('click', (event) => {
            // Impede que o clique se propague para o 'document'
            event.stopPropagation();
            // Alterna a classe 'active' na navegação para mostrar/esconder com base no CSS
            mainNav.classList.toggle('active'); 
            // Opcional: Animar o ícone do botão (ex: trocar ☰ por X)
            // mobileMenuButton.classList.toggle('active'); // Você precisaria adicionar CSS para a classe .active no botão
        });

        // Opcional, mas recomendado: Fechar o menu mobile se clicar em um link dentro dele
        mainNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                if (mainNav.classList.contains('active')) {
                    mainNav.classList.remove('active');
                    // mobileMenuButton.classList.remove('active'); // Se estiver animando o botão
                }
            });
        });
        
        // Adiciona um listener global para fechar o menu mobile se clicar fora dele
        document.addEventListener('click', (event) => {
            // Se o menu mobile estiver ativo E o clique não foi dentro do menu E não foi no botão que o abre...
            if (mainNav.classList.contains('active') && !mainNav.contains(event.target) && event.target !== mobileMenuButton) {
                mainNav.classList.remove('active');
                 // mobileMenuButton.classList.remove('active'); // Se estiver animando o botão
            }
        });
    }

});