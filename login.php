<?php
session_start();
include "conexion.php";
$email=$_POST['email'];
$pass=$_POST['password'];
$q=$conn->query("SELECT * FROM usuarios WHERE email='$email'");
if($q->num_rows>0){
$u=$q->fetch_assoc();
if(password_verify($pass,$u['password'])){
$_SESSION['usuario']=$email;
header("Location: dashboard.php");
}else{echo "Contraseña incorrecta";}
}else{echo "Usuario no encontrado";}
?>