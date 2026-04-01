<?php
include("verifica_login.php");
include("database.php");
$id=$_GET['id'];
$conn = (new database())->getConnection();
$u = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM usuarios WHERE id=$id"));
?>

<form method="POST">
<input name="nome" value="<?php echo $u['nome']; ?>">
<input name="email" value="<?php echo $u['email']; ?>">
<button>Salvar</button>
</form>