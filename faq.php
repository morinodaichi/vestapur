<?php
// ==========================================================================
// VERSALLES RPG - O TOMO DO CONHECIMENTO (FAQ) (v2)
// ==========================================================================

// --- 1. BOOTSTRAP E CONFIGURAÇÃO DA PÁGINA ---
$pageTitle = 'Tomo do Conhecimento (FAQ)';
// Página pública, mas mantemos o header para consistência visual.
require_once 'core/header.php';

// --- 2. DADOS DO FAQ (PLACEHOLDER) ---
// Em um sistema mais complexo, isso poderia vir de um banco de dados.
$faqCategories = [
    'Conta & Acesso' => [
        [
            'question' => 'Esqueci minha senha. Como posso recuperá-la?',
            'answer' => 'Na página de login, clique em "Esqueceu sua senha?". Você receberá um email com as instruções para forjar uma nova chave de acesso para sua conta.'
        ],
        [
            'question' => 'Posso mudar meu nome de usuário ou email?',
            'answer' => 'Sim. Na página de "Configurações", você encontrará as opções para alterar tanto seu nome de usuário (Nickname) quanto o email associado à sua conta de aventureiro.'
        ]
    ],
    'Perfil & Clãs' => [
        [
            'question' => 'Como funciona o sistema de Clãs?',
            'answer' => 'Os Clãs são afiliações que adicionam um toque de identidade ao seu perfil. Atualmente, eles são um elemento cosmético para exibir seu alinhamento, mas futuras atualizações podem trazer funcionalidades exclusivas para cada clã.'
        ],
        [
            'question' => 'Por que não consigo ver o botão "Editar Perfil"?',
            'answer' => 'O botão "Editar Perfil" só é visível na sua própria página de perfil. Você não pode editar o perfil de outros aventureiros.'
        ]
    ],
    'Oficina & Criações' => [
        [
            'question' => 'Qualquer um pode publicar na Oficina de Criação?',
            'answer' => 'Sim! A Oficina é um espaço aberto para toda a comunidade. Basta acessar a página da Oficina, clicar em "Publicar Criação" e seguir as instruções. Lembre-se de respeitar os direitos autorais e as regras da comunidade descritas em nosso Pacto (Termos de Serviço).'
        ],
        [
            'question' => 'Posso vender minhas criações na plataforma?',
            'answer' => 'Inicialmente, a Oficina é um espaço para compartilhamento gratuito. O Marketplace para criadores da comunidade é um recurso que está em nosso mapa de desenvolvimento para o futuro.'
        ]
    ]
];

?>

<div class="faq-container">
    <header class="page-header">
        <h1 class="page-title">Tomo do Conhecimento</h1>
        <p class="page-subtitle">Respostas para as dúvidas mais comuns dos aventureiros do nosso universo.</p>
    </header>

    <div class="faq-content">
        <?php foreach ($faqCategories as $category => $questions): ?>
            <section class="faq-category">
                <h2 class="category-title"><?= sanitize($category) ?></h2>
                <div class="faq-list">
                    <?php foreach ($questions as $item): ?>
                        <details class="faq-item">
                            <summary class="faq-question">
                                <?= sanitize($item['question']) ?>
                            </summary>
                            <div class="faq-answer">
                                <p><?= sanitize($item['answer']) ?></p>
                            </div>
                        </details>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endforeach; ?>
    </div>
</div>

<?php
// --- 4. INCLUIR O FOOTER ---
require_once 'core/footer.php';
?>