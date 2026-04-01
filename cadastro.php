<?php
include("database.php");
$database = new database();
$conn = $database->getConnection();
if($_POST){
    $sql="INSERT INTO usuarios(nome,email,senha) VALUES('".$_POST['nome']."','".$_POST['email']."','".$_POST['senha']."')";
    mysqli_query($conn,$sql);
    header("Location:login.php");
}
?>

<form method="POST">
<input name="nome">
<input name="email">
<input name="senha">
<button>Cadastrar</button>
</form>
