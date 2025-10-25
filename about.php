<?php
// ==========================================================================
// VERSALLES RPG - A PÁGINA DA LENDA (Sobre) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Sobre a Lenda de Versalles';
// Nota: Esta página é pública, então teoricamente não precisa do auth_guard.
// Mas para manter a consistência do header (com menu de usuário se logado), vamos mantê-lo.
require_once 'core/header.php';

?>

<div class="about-container">
    <header class="page-header">
        <h1 class="page-title">Nosso Credo</h1>
        <p class="page-subtitle">Mais do que um jogo, uma nova era para o RPG.</p>
    </header>

    <section class="about-section">
        <div class="about-text-block">
            <h2>Forjado em Sonhos, Guiado pela Perfeição.</h2>
            <p>
                Versalles RPG nasceu de uma insatisfação com o comum e de uma busca incansável pela experiência definitiva. Em um mundo de sistemas complexos e ferramentas desconectadas, sonhamos com um ecossistema onde a imersão é ininterrupta, a criatividade é ilimitada e a comunidade é a verdadeira protagonista.
            </p>
            <p>
                Nossa missão é simples e audaciosa: construir a plataforma que sempre sonhamos em ter como jogadores e mestres. Um lugar onde a tecnologia serve à história, e não o contrário. Onde cada pixel, cada linha de código e cada mecânica são meticulosamente polidos para criar não apenas um jogo, mas um universo vivo.
            </p>
        </div>
    </section>

    <section class="about-section creator-section">
        <div class="creator-image">
            <img src="https://placehold.co/400x400/0a0f1e/E8C468?text=Mori+Daichi" alt="Foto de Mori Daichi">
        </div>
        <div class="creator-info">
            <h2>O Arquiteto da Lenda</h2>
            <h3>Mori Daichi - Fundador & Diretor Criativo</h3>
            <p>
                Empresário e artista, Mori é a força motriz por trás do universo de Versalles. Com uma visão que une a paixão pela arte e a precisão da tecnologia, ele lidera a <a href="#">CoffeeChroma Studios</a> na missão de redefinir os limites do entretenimento digital. Versalles é a culminação de anos de experiência, unindo a narrativa dos RPGs de mesa com o poder de uma plataforma digital construída para o futuro.
            </p>
        </div>
    </section>

    <section class="about-section">
        <h2 class="section-title">Os Pilares de Versalles</h2>
        <div class="pillars-grid">
            <div class="pillar-card">
                <div class="pillar-icon">★</div>
                <h3>Imersão Total</h3>
                <p>Desde a nossa estética sombria e elegante até a integração perfeita das ferramentas, cada detalhe é projetado para manter você dentro da história.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon">★</div>
                <h3>Ferramentas Poderosas</h3>
                <p>Oferecemos um conjunto de ferramentas unificado — do VTT à Oficina de Criação — que dá poder a mestres e jogadores para forjarem suas próprias lendas.</p>
            </div>
            <div class="pillar-card">
                <div class="pillar-icon">★</div>
                <h3>Comunidade Soberana</h3>
                <p>Acreditamos que o futuro do RPG é colaborativo. A Oficina, os perfis de clã e as ferramentas sociais são o coração do nosso ecossistema.</p>
            </div>
        </div>
    </section>

    <section class="about-section cta-section">
        <h2>Junte-se à Lenda</h2>
        <p>Sua aventura está prestes a começar. Explore o mercado, encontre sua guilda na taverna ou comece a forjar sua própria crônica hoje mesmo.</p>
        <a href="store.php" class="cta-button">Explorar o Mercado</a>
    </section>

</div>

<?php
// --- 4. INCLUIR O FOOTER ---
require_once 'core/footer.php';
?>