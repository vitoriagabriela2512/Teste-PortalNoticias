<?php
include("verifica_login.php");
include("database.php");

$id=$_GET['id'];
$conn = (new database())->getConnection();
mysqli_query($conn, "DELETE FROM noticias WHERE id=$id AND autor={$_SESSION['usuario']}");
header("Location: dashboard.php");

?>