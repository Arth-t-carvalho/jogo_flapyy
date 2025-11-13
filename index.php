<?php
// --------------------------------------------------------
// 1. CONFIGURAÇÃO DE CONEXÃO COM O BANCO DE DADOS
// --------------------------------------------------------
$DB_CONFIG = [
    'host' => 'localhost',
    'user' => 'root', 
    'password' => '', // Senha vazia (padrão XAMPP/WAMP)
    'database' => 'flappy_game_db'
];

$top_scores = [];
$others_scores = [];

try {
    // Tenta estabelecer a conexão
    $conn = new mysqli(
        $DB_CONFIG['host'], 
        $DB_CONFIG['user'], 
        $DB_CONFIG['password'], 
        $DB_CONFIG['database']
    );

    // Verifica se houve erro na conexão
    if ($conn->connect_error) {
        throw new Exception("Falha na conexão com o MySQL: " . $conn->connect_error);
    }

    // --------------------------------------------------------
    // 2. BUSCA NO BANCO DE DADOS
    // --------------------------------------------------------
    $sql = "SELECT score, image_path FROM highscores ORDER BY score DESC LIMIT 50";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $counter = 0;
        while($row = $result->fetch_assoc()) {
            if ($counter < 3) {
                // Os 3 primeiros vão para o ranking principal
                $top_scores[] = $row;
            } else {
                // Os outros vão para a galeria
                $others_scores[] = $row;
            }
            $counter++;
        }
    }

    $conn->close();

} catch (Exception $e) {
    // É importante usar error_log para não imprimir erro na tela e quebrar o HTML/CSS
    error_log("Erro no Ranking: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeria com Menu e Ranking</title>
    <link rel="stylesheet" href="style.css"> 
</head>

<body>

    <header class="main-header">
        <nav class="main-nav">
            <a href="#home" class="nav-logo">🏆 RANKING SITE</a>
            <ul class="nav-list">
                <li><a href="#galeria">Galeria</a></li>
                <li><a href="#ranking">Ranking</a></li>
                <li><a href="#contato">Contato</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section id="ranking" class="ranking-section">
            <h2 class="section-title">⭐ TOP 3 - maiores pontuações</h2>

            <div class="ranking-list" id="ranking-container">
                
                <?php if (count($top_scores) > 0): ?>
                    <?php foreach ($top_scores as $index => $item): ?>
                        <?php 
                            // Define a classe CSS baseada na posição
                            $rank_class = '';
                            if ($index === 1) $rank_class = 'rank-2';
                            if ($index === 2) $rank_class = 'rank-3';
                            $rank_display = $index + 1;
                            
                            // CORREÇÃO: Usa o prefixo 'imagens/' que deve estar acessível pelo servidor web
                            $image_path = "imagens/" . $item['image_path']; 
                        ?>
                        <div class="ranking-item <?php echo $rank_class; ?>">
                            <div class="ranking-image-box">
                                <img src="<?php echo $image_path; ?>" alt="Score <?php echo $item['score']; ?>" class="ranking-image">
                            </div>
                            <div class="item-info">
                                <span class="rank"><?php echo $rank_display; ?>°</span>
                                <p class="image-name">Score Máximo</p>
                                <p class="votes"><?php echo $item['score']; ?> Pontos</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="text-align: center; padding: 20px;">Nenhum placar registrado ainda. Jogue o Flappy Dedo!</p>
                <?php endif; ?>
            </div>

        </section>

        <section id="galeria" class="gallery-section">
            <h2 class="section-title">outros jogadores</h2>
            <div class="gallery-container">
                <?php if (count($others_scores) > 0): ?>
                    <?php foreach ($others_scores as $item): ?>
                        <?php $image_path = "imagens/" . $item['image_path']; ?> 
                        <div class="gallery-item">
                            <img src="<?php echo $image_path; ?>" alt="Score <?php echo $item['score']; ?>">
                            <p><?php echo $item['score']; ?> Pontos</p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Galeria vazia.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <div id="imageModal" class="modal">
        <span class="close-button">&times;</span>
        <img class="modal-content" id="modalImage">
        <div id="caption" class="caption-text"></div>
    </div>
    <script src="script.js"></script>
</body>

</html>