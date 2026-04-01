<?php
include("database.php");

$db = new database();
$conn = $db->getConnection();

// 🔍 DEBUG: ver se tá chegando dados
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $titulo = $_POST['titulo'] ?? '';
    $noticia = $_POST['noticia'] ?? '';
    $imagem = $_POST['imagem'] ?? '';

    if(empty($titulo) || empty($noticia)){
        die("Preencha todos os campos obrigatórios!");
    }

    $autor = 1;

    $sql = "INSERT INTO noticias (titulo, noticia, imagem, autor, data) 
            VALUES ('$titulo', '$noticia', '$imagem', '$autor', NOW())";

    if(mysqli_query($conn, $sql)){
        echo "✅ Notícia cadastrada com sucesso! <br>";
        echo "<a href='index.php'>Ver site</a>";
    } else {
        echo "❌ Erro no SQL: " . mysqli_error($conn);
    }

} else {
    echo "❌ Formulário não foi enviado corretamente";
}
?>