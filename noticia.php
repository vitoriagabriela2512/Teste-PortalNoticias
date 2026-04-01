<?php
include("database.php");
$database = new database();
$conn = $database->getConnection();
?>
<h1><?php echo $n['titulo']; ?></h1>
<p><?php echo $n['nome']; ?></p>
<img src="<?php echo $n['imagem']; ?>">
<p><?php echo $n['noticia']; ?></p>