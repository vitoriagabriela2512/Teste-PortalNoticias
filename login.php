<?php
include("database.php");
include("funcoes.php");

if($_POST){
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    if(login($email, $senha)){
        header("Location: dashboard.php");
    } else {
        echo "Usuário ou senha inválidos";
    }
}
?>

<form method="POST">
<input name="email">
<input name="senha" type="password">
<button>Entrar</button>
</form>