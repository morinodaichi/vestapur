// ==========================================================================
// VERSALLES RPG - AUTHENTICATION ENGINE (v2)
// FILOSOFIA: "PERFEIÇÃO ACIMA DE TUDO"
// ==========================================================================

document.addEventListener('DOMContentLoaded', () => {

    // --- 1. INICIALIZAÇÃO DO FIREBASE ---
    // Este código só funcionará se o Firebase for inicializado corretamente no HTML.
    // Certifique-se de que os SDKs do Firebase estão no seu index.php e register.php.




    const auth = firebase.auth();


    // --- 2. SELEÇÃO DOS ELEMENTOS DO FORMULÁRIO ---
    const loginForm = document.querySelector('#login-form');
    const registerForm = document.querySelector('#register-form');


    // --- 3. FUNÇÕES DE COMUNICAÇÃO COM O BACK-END (API) ---

    /**
     * Envia os dados do novo usuário para o nosso servidor PHP para serem salvos no DB local.
     * @param {string} uid - O User ID único do Firebase.
     * @param {string} username - O nome de usuário escolhido.
     * @param {string} email - O email do usuário.
     * @returns {Promise<boolean>} - True se for bem-sucedido, false caso contrário.
     */
    async function createUserInLocalDB(uid, username, email) {
        try {
            const response = await fetch('api/create_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ uid, username, email }),
            });
            const result = await response.json();
            return result.status === 'success';
        } catch (error) {
            console.error('API Error (createUserInLocalDB):', error);
            return false;
        }
    }

    /**
     * Pede ao nosso servidor PHP para criar uma sessão de login.
     * @param {string} idToken - O token de autenticação do Firebase.
     * @returns {Promise<boolean>} - True se for bem-sucedido, false caso contrário.
     */
    async function createPhpSession(idToken) {
         try {
            const response = await fetch('api/create_session.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ idToken }),
            });
            const result = await response.json();
            return result.status === 'success';
        } catch (error) {
            console.error('API Error (createPhpSession):', error);
            return false;
        }
    }


    // --- 4. LÓGICA DO FORMULÁRIO DE REGISTRO ---
    if (registerForm) {
        const submitButton = registerForm.querySelector('.submit-button');
        const originalButtonText = submitButton.textContent;

        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            submitButton.disabled = true;
            submitButton.textContent = 'Forjando Conta...';

            const username = registerForm.username.value;
            const email = registerForm.email.value;
            const password = registerForm.password.value;
            const confirmPassword = registerForm['confirm-password'].value;

            if (password !== confirmPassword) {
                // TODO: Substituir por uma notificação de UI mais elegante
                alert('As senhas não coincidem!');
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
                return;
            }

            try {
                // Passo 1: Criar usuário no Firebase
                const userCredential = await auth.createUserWithEmailAndPassword(email, password);
                const user = userCredential.user;

                // Passo 2: Salvar no nosso banco de dados
                const localDbSuccess = await createUserInLocalDB(user.uid, username, email);
                if (!localDbSuccess) throw new Error('Falha ao registrar no banco de dados local.');

                // Passo 3: Criar a sessão PHP para login automático
                const idToken = await user.getIdToken();
                const sessionSuccess = await createPhpSession(idToken);
                if (!sessionSuccess) throw new Error('Falha ao iniciar a sessão.');
                
                // Passo 4: Redirecionar para a home
                window.location.href = 'home.php';

            } catch (error) {
                console.error('Registration Error:', error.message);
                // TODO: Substituir por uma notificação de UI mais elegante
                alert(`Erro: ${error.message}`);
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }
        });
    }


    // --- 5. LÓGICA DO FORMULÁRIO DE LOGIN ---
    if (loginForm) {
        const submitButton = loginForm.querySelector('.submit-button');
        const originalButtonText = submitButton.textContent;

        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            submitButton.disabled = true;
            submitButton.textContent = 'Entrando...';

            const email = loginForm.email.value;
            const password = loginForm.password.value;

            try {
                // Passo 1: Fazer login no Firebase
                const userCredential = await auth.signInWithEmailAndPassword(email, password);
                
                // Passo 2: Obter o token e criar a sessão no nosso servidor
                const idToken = await userCredential.user.getIdToken();
                const sessionSuccess = await createPhpSession(idToken);
                if (!sessionSuccess) throw new Error('Não foi possível estabelecer uma sessão segura.');

                // Passo 3: Redirecionar para a home
                window.location.href = 'home.php';

            } catch (error) {
                console.error('Login Error:', error.message);
                // TODO: Substituir por uma notificação de UI mais elegante
                alert('Email ou senha inválidos. Tente novamente.');
                submitButton.disabled = false;
                submitButton.textContent = originalButtonText;
            }
        });
    }

});