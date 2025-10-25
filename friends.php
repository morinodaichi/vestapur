<?php
// ==========================================================================
// VERSALLES RPG - A TAVERNA (Lista de Companheiros) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Companheiros e Alianças';
require_once 'core/header.php'; // Carrega o header, que executa o auth_guard e nos dá $currentUser

// --- 2. LÓGICA DE DADOS (PLACEHOLDER) ---
// Em um aplicativo real, aqui você faria 3 consultas SQL:
// 1. Buscar amigos confirmados (JOIN users ON friends.status = 'confirmed')
// 2. Buscar pedidos recebidos (JOIN users ON friends.status = 'pending' AND friends.action_user_id != $currentUser['id'])
// 3. Buscar pedidos enviados (JOIN users ON friends.status = 'pending' AND friends.action_user_id == $currentUser['id'])

// Por enquanto, vamos usar dados de placeholder para construir o design.
$pendingRequests = [
    ['username' => 'Arcanist_Alex', 'avatar' => 'https://placehold.co/100x100/4a5568/E8C468?text=A'],
    ['username' => 'Rogue_Shadow', 'avatar' => 'https://placehold.co/100x100/4a5568/E8C468?text=R'],
];

$friendsList = [
    ['username' => 'Sir_Gawain', 'avatar' => 'https://placehold.co/100x100/0a0f1e/E8C468?text=G', 'status' => 'Online', 'clan' => 'Triskelion'],
    ['username' => 'Mage_Lyra', 'avatar' => 'https://placehold.co/100x100/0a0f1e/E8C468?text=L', 'status' => 'Jogando "Crônicas Sombrias"', 'clan' => 'Targaryen'],
    ['username' => 'Bard_Elara', 'avatar' => 'https://placehold.co/100x100/0a0f1e/E8C468?text=E', 'status' => 'Offline', 'clan' => 'Versalles'],
];

?>

<div class="friends-container">
    <header class="page-header">
        <h1 class="page-title">A Taverna</h1>
        <p class="page-subtitle">Gerencie seus companheiros e alianças.</p>
    </header>

    <div class="friends-grid">
        
        <div class="friends-main-col">
            
            <div class="profile-widget">
                <div class="widget-header"><h2>Pedidos de Aliança (<?= count($pendingRequests) ?>)</h2></div>
                <div class="widget-body">
                    <ul class="friend-list">
                        <?php if (empty($pendingRequests)): ?>
                            <li class="empty-list-item">Nenhum pedido pendente.</li>
                        <?php else: ?>
                            <?php foreach ($pendingRequests as $request): ?>
                                <li class="friend-card request-card">
                                    <img src="<?= $request['avatar'] ?>" alt="Avatar de <?= $request['username'] ?>" class="friend-avatar">
                                    <div class="friend-info">
                                        <span class="friend-name"><?= $request['username'] ?></span>
                                        <span class="friend-status">Deseja se juntar à sua guilda.</span>
                                    </div>
                                    <div class="friend-actions">
                                        <button class="friend-button accept" title="Aceitar"><i class="icon-accept"></i></button>
                                        <button class="friend-button decline" title="Recusar"><i class="icon-decline"></i></button>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

            <div class="profile-widget">
                <div class="widget-header"><h2>Minha Guilda (<?= count($friendsList) ?>)</h2></div>
                <div class="widget-body">
                    <ul class="friend-list">
                        <?php if (empty($friendsList)): ?>
                            <li class="empty-list-item">Você ainda não forjou alianças.</li>
                        <?php else: ?>
                            <?php foreach ($friendsList as $friend): ?>
                                <li class="friend-card">
                                    <img src="<?= $friend['avatar'] ?>" alt="Avatar de <?= $friend['username'] ?>" class="friend-avatar">
                                    <div class="friend-info">
                                        <span class="friend-name"><?= $friend['username'] ?></span>
                                        <span class="friend-status <?= strtolower($friend['status']) ?>"><?= $friend['status'] ?></span>
                                    </div>
                                    <div class="friend-actions">
                                        <button class="friend-button message" title="Mensagem"><i class="icon-message"></i></button>
                                        <a href="profile.php?user=<?= $friend['username'] ?>" class="friend-button view-profile" title="Ver Perfil">
                                            <i class="icon-profile"></i>
                                        </a>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

        </div>

        <div class="friends-side-col">
            
            <div class="profile-widget">
                <div class="widget-header"><h2>Encontrar Aventureiro</h2></div>
                <div class="widget-body">
                    <form id="add-friend-form">
                        <p class="form-description">Adicione um companheiro usando seu Nickname único.</p>
                        <div class="form-group">
                            <input type="text" id="friend-username" name="username" required placeholder="Ex: @MoriDaichi">
                            <label for="friend-username">@Nickname do Aventureiro</label>
                        </div>
                        <button type="submit" class="submit-button">Enviar Pedido de Aliança</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
require_once 'core/footer.php';
?>