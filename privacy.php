<?php
// ==========================================================================
// VERSALLES RPG - O JURAMENTO DO SIGILO (Política de Privacidade) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Juramento do Sigilo (Política de Privacidade)';
// Página pública, mas mantemos o header para consistência visual.
require_once 'core/header.php';

?>

<div class="legal-container">
    <header class="page-header">
        <h1 class="page-title">Juramento do Sigilo</h1>
        <p class="page-subtitle">Como protegemos as informações da sua jornada. Atualizado em 20 de Outubro de 2025.</p>
    </header>

    <div class="legal-content">
        <section>
            <h2>1. Nosso Compromisso</h2>
            <p>
                No Universo de Versalles, sua privacidade é uma honra que juramos proteger. Este Juramento detalha quais informações coletamos, por que as coletamos e como garantimos que seu sigilo seja mantido, permitindo que você se concentre no que importa: sua aventura.
            </p>
        </section>

        <section>
            <h2>2. As Informações que Coletamos</h2>
            <p>
                Para forjar sua identidade no Universo, coletamos as seguintes informações:
            </p>
            <p>
                <strong>Informações Fornecidas por Você:</strong> Ao se registrar, você nos fornece seu email, um nome de usuário único e uma senha. Ao personalizar seu perfil, você pode optar por fornecer informações adicionais, como sua biografia, clã, gênero de jogo favorito e imagens (avatar, banner, fundo).
            </p>
            <p>
                <strong>Informações de Atividade:</strong> Coletamos informações sobre sua jornada, como as crônicas das quais você participa, os itens que você adquire no Mercado ou publica na Oficina, e suas interações com outros Aventureiros (como listas de amigos).
            </p>
        </section>
        
        <section>
            <h2>3. Como Usamos Suas Informações</h2>
            <p>
                Usamos suas informações para um único propósito: tornar sua experiência no Universo de Versalles a mais imersiva e personalizada possível. Isso inclui:
            </p>
            <p>
                - Manter e proteger sua conta de Aventureiro.
                - Exibir seu perfil para outros membros da comunidade, conforme suas customizações.
                - Recomendar crônicas ou itens no Mercado que possam lhe interessar.
                - Operar e melhorar as ferramentas da plataforma, como a Taverna e a Oficina.
            </p>
        </section>

        <section>
            <h2>4. Compartilhamento de Informações</h2>
            <p>
                Seu sigilo é absoluto. **Nós não vendemos, alugamos ou compartilhamos suas informações pessoais com terceiros para fins de marketing.** As únicas informações visíveis para outros são aquelas que você escolhe exibir em seu perfil público.
            </p>
        </section>

        <section>
            <h2>5. A Segurança do seu Baú Digital</h2>
            <p>
                Empregamos medidas de segurança robustas, incluindo criptografia e protocolos de autenticação seguros, para proteger suas informações contra acesso não autorizado. Sua senha é criptografada e nunca temos acesso a ela em texto plano.
            </p>
        </section>
        
        <section>
            <h2>6. Seus Direitos e Controle</h2>
            <p>
                Você tem controle total sobre suas informações. Através da página de Configurações, você pode editar ou remover as informações do seu perfil a qualquer momento. Você também pode solicitar a exclusão completa da sua conta, o que removerá permanentemente seus dados de nossos sistemas ativos.
            </p>
        </section>
    </div>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
require_once 'core/footer.php';
?>