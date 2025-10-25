<?php
// ==========================================================================
// VERSALLES RPG - FOOTER MESTRE E CARREGADOR DE SCRIPTS (v2)
// FILOSOFIA: "ENCERRAMENTO ELEGANTE, PERFORMANCE MÁXIMA"
// ==========================================================================
// Este arquivo fecha a estrutura principal da página e carrega os scripts
// essenciais no final do corpo do documento, uma prática fundamental
// para a otimização da velocidade de carregamento.
// ==========================================================================
?>
        </main> <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-links">
                <a href="about.php"><?= trans('footer_about') ?></a>
                <a href="terms.php"><?= trans('footer_terms') ?></a>
                <a href="privacy.php"><?= trans('footer_privacy') ?></a>
                <a href="faq.php"><?= trans('footer_faq') ?></a>
            </div>
            <div class="footer-copyright">
                <p>&copy; <?= date('Y') ?> Versalles RPG. <?= trans('footer_copyright') ?></p>
            </div>
        </div>
    </footer>



    <script src="assets/js/main.js"></script>

    <?php
    // Carrega scripts JavaScript específicos para a página, se existirem.
    // CORREÇÃO: Removidas as barras invertidas \' que causavam erro de sintaxe.
    $currentPage = basename($_SERVER['PHP_SELF'], '.php');
    if (file_exists("assets/js/{$currentPage}.js")) {
        echo "<script src='assets/js/{$currentPage}.js'></script>";
    }
    // Exceção: carregar o editor na página de configurações
    if ($currentPage === 'settings' && file_exists("assets/js/profile-editor.js")) {
         echo "<script src='assets/js/profile-editor.js'></script>";
    }
    // Incluir firebase-auth.js em todas as páginas que o utilizam (index e register já o fazem diretamente)
    // Para outras páginas que precisem de interação com Firebase JS, ele já é inicializado via PHP no header.
    // O firebase-auth.js contém a lógica de login/registro e deve ser incluído onde os formulários estão.
    // Para páginas internas, a lógica de autenticação é geralmente tratada no backend via auth_guard.
    // Se houver necessidade de interações JS com Firebase em outras páginas, o script deve ser incluído especificamente.
    ?>

</body>
</html>