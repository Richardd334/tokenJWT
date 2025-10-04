<?php
session_start();
// Si no hay sesión, intentar leer token JWT de cookie 'auth_token'
if (empty($_SESSION['user_id'])) {
	if (!empty($_COOKIE['auth_token'])) {
		try {
			// Asegurarse de cargar configuración y autoload desde la raíz del proyecto
			require_once __DIR__ . '/../../../config/config.php';
			require_once __DIR__ . '/../../../vendor/autoload.php';

			$token = urldecode($_COOKIE['auth_token']);
			$decoded = \Firebase\JWT\JWT::decode($token, new \Firebase\JWT\Key(SECRET_KEY, 'HS256'));
			// establecer sesión usando los datos del token
			$_SESSION['user_id'] = $decoded->data->id ?? null;
			$_SESSION['user_email'] = $decoded->data->correo ?? null;
		} catch (\Exception $e) {
			// token inválido -> continuar a redirección
		}
	}

	if (empty($_SESSION['user_id'])) {
		header('Location: /JWT/app/view/forms/loginForm.php');
		exit;
	}
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="utf-8">
	<title>Dashboard</title>
	<link rel="stylesheet" href="/JWT/app/view/css/login.css">
</head>
<body>
	<div class="container">
		<h1>Bienvenido</h1>
		<p>Has iniciado sesión como: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>
		<p><a href="/JWT/controller/scripts/logout.php">Cerrar sesión</a></p>
	</div>
</body>
</html>
