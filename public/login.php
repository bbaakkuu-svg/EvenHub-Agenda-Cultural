<?php
declare(strict_types=1);

/**
 * Controlador de Inicio de Sesión (public/login.php)
 * Procesa el formulario de acceso para el personal municipal.
 */

require_once __DIR__ . '/../app/Support/auth.php';
require_once __DIR__ . '/../app/Support/helpers.php';

try {
    require_once __DIR__ . '/../config/config.php';
} catch (Throwable $ex) {
    error_log('[FLOCK Configuración] ' . $ex->getMessage());
    $errorConfiguracion = true;
}

iniciarSesionSegura();

if (estaAutenticado()) {
    header('Location: admin/index.php');
    exit;
}

$error = $_SESSION['flash_error'] ?? (
    !empty($errorConfiguracion)
        ? 'No se pudo cargar la configuración de la aplicación.'
        : null
);
$aviso = $_SESSION['flash_aviso'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_aviso']);

$username = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usernameEnviado = $_POST['username'] ?? '';
    $passwordEnviado = $_POST['password'] ?? '';
    $username = is_string($usernameEnviado) ? trim($usernameEnviado) : '';
    $password = is_string($passwordEnviado) ? $passwordEnviado : '';

    $resultado = intentarLogin($username, $password);

    if ($resultado['exito']) {
        header('Location: admin/index.php');
        exit;
    }

    $error = $resultado['error'];
}

$pageTitle = 'Acceso al Panel de Gestión';
$activeNav = 'login';
$basePath  = '';

require_once __DIR__ . '/../app/Views/layout/header.php';
require_once __DIR__ . '/../app/Views/auth/login.php';
require_once __DIR__ . '/../app/Views/layout/footer.php';
