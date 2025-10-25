<?php
// ==========================================================================
// VERSALLES RPG - O PORTAL DE CRIAÇÃO (v2)
// ==========================================================================

// Inicia a sessão para verificar o status de login.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// **A SENTINELA DO PORTAL**
// Se o aventureiro já está logado, ele é guiado para o coração
// do universo (home.php). Não faz sentido criar uma nova conta.
if (isset($_SESSION['user_id'])) {
    header('Location: home.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forjar Identidade - Versalles RPG</title>
    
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
            
            <form id="register-form" action="#" method="post" novalidate>
                
                <div class="form-group">
                    <input type="text" id="username" name="username" required>
                    <label for="username">Seu Nome de Aventureiro</label>
                </div>

                <div class="form-group">
                    <input type="email" id="email" name="email" required>
                    <label for="email">Seu Email</label>
                </div>

                <div class="form-group">
                    <input type="password" id="password" name="password" required>
                    <label for="password">Crie uma Senha Secreta</label>
                </div>

                <div class="form-group">
                    <input type="password" id="confirm-password" name="confirm-password" required>
                    <label for="confirm-password">Confirme sua Senha</label>
                </div>

                <button type="submit" class="submit-button">Forjar Identidade</button>
            </form>

            <p class="footer-link">
                Já é uma lenda? <a href="index.php">Entre no universo.</a>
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