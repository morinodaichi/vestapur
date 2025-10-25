<?php
require_once __DIR__ . '/core/bootstrap.php';
// ==========================================================================
// VERSALLES RPG - O PORTAL DE ENTRADA (v2)
// ==========================================================================


// **A SENTINELA DO PORTAL**
// Se o aventureiro já está logado, ele é guiado diretamente para o coração
// do universo (home.php), pulando este portal.
if (is_logged_in()) { // Assumindo que is_logged_in() existe em functions.php
    header('Location: home.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo ao Universo de Versalles</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=Cinzel:wght@700&family=Poppins:wght@200;400;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <main class="auth-container">
        
        <div class="auth-card">
            
            <div class="logo-container">
                <h1 class="logo-main">Versalles</h1>
                <h2 class="logo-sub">RPG</h2>
            </div>
            
            <form id="login-form" action="#" method="post" novalidate>
                <div class="form-group">
                    <input type="email" id="email" name="email" required>
                    <label for="email">Seu Email de Aventureiro</label>
                </div>

                <div class="form-group">
                    <input type="password" id="password" name="password" required>
                    <label for="password">Sua Senha Secreta</label>
                </div>

                <button type="submit" class="submit-button">Entrar no Universo</button>
            </form>

            <p class="footer-link">
                Ainda não é uma lenda? <a href="register.php">Forje sua identidade aqui.</a>
            </p>
        </div>

    </main>

    
    <?php require_once 'core/bootstrap.php'; ?>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-app.js"></script>
    <script src="https://www.gstatic.com/firebasejs/8.10.1/firebase-auth.js"></script>
    <script>
        const firebaseConfig = {
            apiKey: "<?php echo FIREBASE_API_KEY; ?>",
            authDomain: "<?php echo FIREBASE_AUTH_DOMAIN; ?>",
            projectId: "<?php echo FIREBASE_PROJECT_ID; ?>",
            storageBucket: "<?php echo FIREBASE_STORAGE_BUCKET; ?>",
            messagingSenderId: "<?php echo FIREBASE_MESSAGING_SENDER_ID; ?>",
            appId: "<?php echo FIREBASE_APP_ID; ?>"
        };
        if (!firebase.apps.length) {
            firebase.initializeApp(firebaseConfig);
        }
    </script>
    <script src="assets/js/firebase-auth.js"></script>
    </body>
</html>