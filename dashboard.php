<?php
session_start();
if(!isset($_SESSION['usuario'])){header("Location: index.php");}
?>
<!DOCTYPE html>
<html>
<head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-success text-white vh-100 d-flex justify-content-center align-items-center flex-column">
<h1>Bienvenido</h1>
<p><?php echo $_SESSION['usuario']; ?></p>
<a href="logout.php" class="btn btn-dark">Cerrar sesión</a>
</body>
</html>