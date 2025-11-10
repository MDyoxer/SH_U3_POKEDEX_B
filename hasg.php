<?php
$password_plana = "gio123"; 
$password_hash = password_hash($password_plana, PASSWORD_DEFAULT);
echo $password_hash; 
?>