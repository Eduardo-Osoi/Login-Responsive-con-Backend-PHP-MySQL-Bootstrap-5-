<?php ?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container vh-100 d-flex justify-content-center align-items-center">
<div class="login-card p-4 rounded shadow">
<h3 class="text-center text-white mb-4">Iniciar Sesión</h3>
<form action="login.php" method="POST">
<input type="email" name="email" class="form-control mb-3" placeholder="Correo" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Contraseña" required>
<button class="btn btn-gradient w-100">Entrar</button>
<p class="text-center mt-3 text-white">
¿No tienes cuenta? <a href="registro.php">Regístrate</a>
</p>
</form>
</div>
</div>
</body>
</html>