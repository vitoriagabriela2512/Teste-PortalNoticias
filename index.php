<?php
include("database.php");
session_start();

$db = new database();
$conn = $db->getConnection();
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Consciência News</title>
<link rel="stylesheet" href="style.css">
<script src="script.js" defer></script>
</head>

<body>

<header>
    <div class="logo-area">
        <img src="img/logotipo.png" class="logo">
        <h1>Consciência News</h1>
    </div>

    <nav>
        <a href="index.php">Início</a>
        <a href="dashboard.php">Meu Painel</a>
        <button onclick="toggleTheme()">🌙</button>
    </nav>
</header>

<section class="banner">
    <h2>Últimas Notícias Religiosas</h2>
    <p>Fique por dentro dos acontecimentos espirituais do mundo</p>
</section>

<main class="container">

<?php
$sql = "SELECT noticias.*, usuarios.nome 
        FROM noticias 
        JOIN usuarios ON noticias.autor = usuarios.id 
        ORDER BY noticias.data DESC";

$res = mysqli_query($conn, $sql);

if(mysqli_num_rows($res) > 0){
    while($n = mysqli_fetch_assoc($res)){
?>

<div class="card">

    <img src="<?php echo $n['imagem']; ?>" alt="noticia">

    <div class="conteudo">
        <h2><?php echo $n['titulo']; ?></h2>

        <p class="resumo">
        <?php
        if(!empty($n['noticia'])){
            $resumo = mb_substr($n['noticia'], 0, 150, 'UTF-8');
            echo $resumo . "...";
        } else {
            echo "Sem conteúdo";
        }
        ?>
        </p>

        <div class="info">
            <span>✍ <?php echo $n['nome']; ?></span>
            <span>📅 <?php echo date('d/m/Y', strtotime($n['data'])); ?></span>
        </div>

        <a href="noticia.php?id=<?php echo $n['id']; ?>" class="btn">
            Ler mais
        </a>
    </div>

</div>

<?php
    }
} else {
    echo "<p>Nenhuma notícia encontrada</p>";
}
?>

</main>

<footer>
    <p>© 2026 Consciência News - Todos os direitos reservados</p>
</footer>

</body>
</html>