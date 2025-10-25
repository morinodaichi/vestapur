<?php
// ==========================================================================
// VERSALLES RPG - BIBLIOTECA OFICIAL (v3 - Sistemas Oficiais)
// ==========================================================================

// --- 1. BOOTSTRAP E ORDEM DE CARREGAMENTO CORRETA ---
require_once __DIR__ . '/core/bootstrap.php';
require_once __DIR__ . '/core/auth_guard.php'; 
require_once __DIR__ . '/core/header.php';

// --- 2. DADOS DOS SISTEMAS OFICIAIS ---
// Substituímos os placeholders pelos sistemas oficiais do Versalles.
$systems = [
    [
        'name' => 'Inseption RPG',
        'description' => 'Um rpg pensado para ser o equivalente de um filme do Tarantino ou Scorsese, focado em temáticas pé no chão como máfia, escola, etc.',
        'image' => 'inception_rpg.jpg', // Você deve criar e colocar esta imagem em /assets/img/systems/
        'page' => 'system_inception.php', 
        'features' => [
            'Regras focadas em narrativa',
            'Criação de personagem rápida',
            'Temáticas "Pé no Chão"'
        ]
    ],
    [
        'name' => 'Contrato de Sangue',
        'description' => 'Um Rpg de Horror corporal, gótico e horror biológico de vampiros e lobisomens.',
        'image' => 'contrato_sangue.jpg', // Você deve criar e colocar esta imagem em /assets/img/systems/
        'page' => 'system_contrato_sangue.php',
        'features' => [
            'Mecânicas de Metamorfose',
            'Sistema de Humanidade (ou Corrupção)',
            'Horror Gótico e Biológico'
        ]
    ],
    [
        'name' => 'Souls Of Abiss',
        'description' => 'Um RPG souls-like focado em ideias de Jogo estilo Dark Souls, Elden Ring, Berserk, etc.',
        'image' => 'souls_of_abiss.jpg', // Você deve criar e colocar esta imagem em /assets/img/systems/
        'page' => 'system_souls_of_abiss.php',
        'features' => [
            'Combate Desafiador e Letal',
            'Mundo Sombrio e Decadente',
            'Exploração baseada em "Bonfires"'
        ]
    ],
    [
        'name' => 'Cronofobia RPG',
        'description' => 'Um RPG de Mesa Cyberpunk, ou melhor, MARXPUNK, com referências de Disco Elysion, viagem no tempo, e etc.',
        'image' => 'cronofobia_rpg.jpg', // Você deve criar e colocar esta imagem em /assets/img/systems/
        'page' => 'system_cronofobia.php',
        'features' => [
            'Sistema de Ideologias (Marxpunk)',
            'Mecânicas de Viagem no Tempo',
            'Foco em Investigação e Diálogo'
        ]
    ]
];

?>

<main class="container">
    <section class="official-library-section">
        <h1>Biblioteca de Sistemas Oficiais</h1>
        <p>Explore aqui os sistemas de RPG oficiais desenvolvidos pela Versalles. Cada sistema oferece um universo único, regras robustas e infinitas possibilidades para suas aventuras.</p>
        
        <div class="systems-grid">
            <?php foreach ($systems as $system): ?>
                <article class="system-card">
                    <a href="<?php echo htmlspecialchars($system['page']); ?>">
                        <img src="assets/img/systems/<?php echo htmlspecialchars($system['image']); ?>" alt="Capa do Sistema <?php echo htmlspecialchars($system['name']); ?>">
                        <h2><?php echo htmlspecialchars($system['name']); ?></h2>
                    </a>
                    <p><?php echo htmlspecialchars($system['description']); ?></p>
                    <ul>
                        <?php foreach ($system['features'] as $feature): ?>
                            <li><?php echo htmlspecialchars($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?php echo htmlspecialchars($system['page']); ?>" class="button">Ver Detalhes</a>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>

<?php
require_once __DIR__ . '/core/footer.php';
?>