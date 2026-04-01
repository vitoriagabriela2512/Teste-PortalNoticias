<?php
function login($email,$senha,$conn){
 $sql="SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
 $res=mysqli_query($conn,$sql);
 if(mysqli_num_rows($res)==1){
 return mysqli_fetch_assoc($res);
 }
 return false;
}
?>