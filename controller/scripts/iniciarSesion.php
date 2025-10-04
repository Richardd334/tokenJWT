<?php
// script para procesar el formulario de login
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use App\Models\User;

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /JWT/app/view/forms/loginForm.php');
    exit;
}

$email = trim($_POST['correo'] ?? '');
$pass = $_POST['clave'] ?? '';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['login_error'] = 'Email inválido';
    header('Location: /JWT/app/view/forms/loginForm.php');
    exit;
}

$user = new User();
$userData = $user->findByCorreo($email);

if (!$userData) {
    $_SESSION['login_error'] = 'Usuario no encontrado';
    header('Location: /JWT/app/view/forms/loginForm.php');
    exit;
}

if (!password_verify($pass, $userData['clave'])) {
    $_SESSION['login_error'] = 'Contraseña incorrecta';
    header('Location: /JWT/app/view/forms/loginForm.php');
    exit;
}

// Login exitoso: guardar datos en sesión y redirigir a dashboard
$_SESSION['user_id'] = $userData['id'];
$_SESSION['user_email'] = $userData['correo'];

header('Location: /JWT/app/view/pages/dashboard.php');
exit;
