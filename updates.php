<?php
require_once __DIR__ . '/core/bootstrap.php';
require_once __DIR__ . '/core/header.php';
?>

<main class="container">
    <section class="updates-section">
        <h1>Updates Semanais do Projeto</h1>
        <p>Acompanhe aqui as últimas novidades e melhorias do projeto Versalles RPG. Nosso compromisso é com a evolução constante e a entrega de uma experiência cada vez mais rica para a comunidade.</p>
        
        <article class="update-item">
            <h2>Update #5 - 24 de Outubro de 2025</h2>
            <h3>REGISTRE-SE PARA O BETA FECHADO DO VERSALLES VTT 3D</h3>
            <p>O Versalles VTT está entrando em sua fase final de produção! Se você tem interesse em jogar em um VTT 3D completo, baseado nas dinâmicas de jogo de Baldur's Gate 3, esta é sua chance.</p>
            <p>Garanta seu acesso ao Beta Fechado: <strong><a href="store.php" style="color: #E8C468;">faça sua pré-venda no Mercado da Versalles</a></strong> até o dia 31 de outubro.</p>
        </article>

        <article class="update-item">
            <h2>Update #4 - 23 de Outubro de 2025</h2>
            <h3>LANÇAMENTO: DESCUBRA "EXO-HERANÇA" PARA ORDEM PARANORMAL</h3>
            <p>Descubra Ordem Paranormal de uma forma que você nunca pensou! O homebrew EXO-HERANÇA para Ordem Paranormal RPG já está disponível com mecânicas inéditas de veículos, novos cultos, rituais e muito mais.</p>
            <p><strong><a href="store.php" style="color: #E8C468;">Conheça ele agora no Mercado Versalles!</a></strong></p>
        </article>
        
        <article class="update-item">
            <h2>Update #3 - 22 de Outubro de 2025</h2>
            <h3>SE TORNE UM CRIADOR VERSALLES E RECEBA 97%</h3>
            <p>Já pensou em criar projetos para a maior plataforma de RPG de Mesa da América Latina? Estamos abrindo as inscrições para Criadores Oficiais Versalles!</p>
            <p>Diferente de outras plataformas, na Versalles você paga apenas 3% de comissão do que vender. Os outros 97% são SEUS!</p>
            <p><strong><a href="workshop.php" style="color: #E8C468;">Confira as condições e se inscreva!</a></strong></p>
        </article>

        <article class="update-item">
            <h2>Update #2 - 21 de Outubro de 2025</h2>
            <h3>Foco: Módulo de Crônicas 101% Funcional e Correções de UI</h3>
            <p>Dando continuidade à preparação da plataforma, esta semana foi focada em dar vida ao coração do Versalles: o sistema de Crônicas!</p>
            <ul>
                <li><strong>"Forja de Crônicas" (Alpha):</strong> A página "Criar Nova Crônica" (<code>campaign-create.php</code>) foi implementada. Agora os Mestres podem forjar suas aventuras, adicionar banners, descrições e definir o status (Recrutando ou Privada).</li>
                <li><strong>"Grimório" Dinâmico:</strong> A página "Minhas Crônicas" (<code>campaigns.php</code>) foi conectada ao banco de dados. Ela não exibe mais placeholders e agora mostra corretamente as crônicas que o usuário joga ou mestra.</li>
                <li><strong>Correção do Menu Mobile:</strong> Um bug persistente que impedia a abertura do menu "hamburger" em dispositivos móveis foi esmagado. (Obrigado a todos que reportaram!)</li>
                <li><strong>Otimizações de Roteamento:</strong> Melhorias no <code>core/footer.php</code> para o carregamento correto de scripts JS específicos de cada página.</li>
            </ul>
            <p>O próximo passo é polir o "Hub da Crônica" (<code>campaign-hub.php</code>) para que ele puxe essas informações dinâmicas!</p>
        </article>

        <article class="update-item">
            <h2>Update #1 - 20 de Outubro de 2025</h2>
            <h3>Foco: Estabilização da Autenticação e Preparação para Novos Módulos</h3>
            <p>Nesta semana, concentramos nossos esforços em:</p>
            <ul>
                <li>Refatoração e otimização do sistema de autenticação Firebase.</li>
                <li>Integração de variáveis de ambiente para maior segurança e flexibilidade.</li>
                <li>Preparação da estrutura para as novas páginas: Jogo Aberto OGL, Biblioteca de Sistemas.</li>
                <li>Correções menores de bugs e melhorias de performance.</li>
            </ul>
            <p>Agradecemos a paciência e feedback da comunidade!</p>
        </article>

        </section>
</main>

<?php
require_once __DIR__ . '/core/footer.php';
?>