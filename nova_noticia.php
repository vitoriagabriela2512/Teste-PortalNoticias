<?php
include("verifica_login.php");
include("database.php");

if($_POST){
    $titulo = $_POST['titulo'];
    $noticia = $_POST['noticia'];
    $imagem = $_POST['imagem'];
    $autor = $_SESSION['usuario'];
    $sql = "INSERT INTO noticias(titulo, noticia, imagem, autor) VALUES('$titulo', '$noticia', '$imagem', $autor)";
    $conn = (new database())->getConnection();
    mysqli_query($conn, $sql);
    header("Location: dashboard.php");
}
?>

<form method="POST">
<input name="titulo">
<textarea name="noticia">-Cristianismo (Catolicismo) - Crise no Santo Sepulcro: Em 29 de março de 2026, no Domingo de Ramos, a polícia israelense bloqueou o acesso à Igreja do Santo Sepulcro em Jerusalém, gerando reações internacionais e protestos da Igreja Católica contra a restrição ao culto.</textarea>
<input name="imagem" placeholder="img/noticia1.png">
<button>Publicar</button>
</form>