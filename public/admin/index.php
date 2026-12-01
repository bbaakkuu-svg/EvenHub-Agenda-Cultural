<?php
declare(strict_types=1);

/**
 * Controlador Principal del Panel de Administración (public/admin/index.php)
 * Panel protegido para el personal municipal con métricas y próximos eventos.
 */

require_once __DIR__ . '/../../app/Support/auth.php';
require_once __DIR__ . '/../../app/Support/helpers.php';
require_once __DIR__ . '/../../app/Models/Evento.php';
require_once __DIR__ . '/../../app/Models/Inscripcion.php';
require_once __DIR__ . '/../../app/Models/EspacioMunicipal.php';

requerirAutenticacion(null, '../login.php');

$usuario = usuarioAutenticado();
$error   = $_SESSION['flash_error'] ?? null;
$aviso   = $_SESSION['flash_aviso'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_aviso']);

$metricas = [
    'proximos_eventos'  => 0,
    'total_reservas'    => 0,
    'plazas_reservadas' => 0,
    'total_espacios'    => 0,
    'pagos_pendientes'  => 0,
];
$proximosEventos = [];
$errorCarga = false;

try {
    $metricas['proximos_eventos'] = Evento::contarProximosActivos();

    $datosInscripciones = Inscripcion::obtenerMetricas();
    $metricas['total_reservas']    = $datosInscripciones['total_reservas'];
    $metricas['plazas_reservadas'] = $datosInscripciones['plazas_reservadas'];
    $metricas['pagos_pendientes']  = Inscripcion::contarPagosPendientes();

    $metricas['total_espacios'] = EspacioMunicipal::contarTodos();
    $proximosEventos = Evento::proximos(5);
} catch (Throwable $e) {
    error_log('Error en dashboard admin: ' . $e->getMessage());
    $error = 'No fue posible sincronizar las métricas con la base de datos.';
    $errorCarga = true;
}

$pageTitle = 'Panel de Gestión Cultural';
$activeNav = 'admin';
$basePath  = '../';

require_once __DIR__ . '/../../app/Views/layout/header.php';
require_once __DIR__ . '/../../app/Views/admin/dashboard.php';
require_once __DIR__ . '/../../app/Views/layout/footer.php';
