<?php
include("verifica_login.php");
include("database.php");
$id=$_GET['id'];
$conn = (new database())->getConnection();
mysqli_query($conn, "DELETE FROM usuarios WHERE id=$id");
header("Location: usuarios.php");
