<?php
include("verifica_login.php");
include("database.php");

$res=mysqli_query($conn,"SELECT * FROM usuarios");
?>

<h1>Usuários</h1>

<?php while($u=mysqli_fetch_assoc($res)){ ?>
<div>
 <?php echo $u['nome']; ?>
 <a href="editar_usuario.php?id=<?php echo $u['id']; ?>">Editar</a>
 <a href="excluir_usuario.php?id=<?php echo $u['id']; ?>">Excluir</a>
</div>
<?php } ?>