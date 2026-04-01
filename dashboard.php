<?php
include("verifica_login.php");
include("database.php");

$conn = (new database())->getConnection();
$id = $_SESSION['usuario'];
$sql = "SELECT * FROM noticias WHERE autor=$id ORDER BY data DESC";
$res = mysqli_query($conn, $sql);

?>

<h1>Meu Painel</h1>
<a href="nova_noticia.php">+ Nova notícia</a>

<?php while($n=mysqli_fetch_assoc($res)){ ?>
<div>
 <h3><?php echo $n['titulo']; ?></h3>
 <a href="editar_noticia.php?id=<?php echo $n['id']; ?>">Editar</a>
 <a href="excluir_noticia.php?id=<?php echo $n['id']; ?>">Excluir</a>
</div>
<? } ?>

<form action="salvar_noticia.php" method="POST">

    <input type="text" name="titulo" placeholder="Título" required><br><br>

    <textarea name="noticia" placeholder="Digite a notícia" required></textarea><br><br>

    <input type="text" name="imagem" placeholder="Caminho da imagem"><br><br>

    <button type="submit">Publicar</button>

</form>