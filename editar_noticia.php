<?php
include("verifica_login.php");
include("database.php");
$id=$_GET['id'];
$conn = (new database())->getConnection();
$n = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM noticias WHERE id=$id"));

?>

<form method="POST">
<input name="titulo" value="<?php echo $n['titulo']; ?>">
<textarea name="noticia"><?php echo $n['noticia']; ?></textarea>
<input name="imagem" value="<?php echo $n['imagem']; ?>">
<button>Salvar</button>
</form>