<?php
include "conexion.php";
if($_POST){
$email=$_POST['email'];
$pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
$conn->query("INSERT INTO usuarios(email,password) VALUES('$email','$pass')");
header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center vh-100">
<form method="POST" class="p-4 bg-light rounded">
<h4>Registro</h4>
<input type="email" name="email" class="form-control mb-2" required>
<input type="password" name="password" class="form-control mb-2" required>
<button class="btn btn-primary w-100">Registrar</button>
</form>
</body>
</html>