<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/Support/helpers.php';
require_once __DIR__ . '/../app/Models/Inscripcion.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    header('Allow: GET');
    http_response_code(405);
    exit;
}

$localizador = $_GET['localizador'] ?? '';
if (!is_string($localizador) || preg_match('/^FLK-[A-F0-9]{16}$/D', $localizador) !== 1) {
    mostrar404('El código de inscripción no es válido.');
}

$inscripcion = Inscripcion::obtenerPorLocalizador($localizador);
if ($inscripcion === null) {
    mostrar404('No se encontró una reserva con ese código.');
}

header('Cache-Control: no-store, private');
header('Referrer-Policy: no-referrer');

$pageTitle = 'Inscripción confirmada';
$activeNav = 'eventos';
$basePath = '';

require_once __DIR__ . '/../app/Views/layout/header.php';
require __DIR__ . '/../app/Views/inscripciones/confirmacion.php';
require_once __DIR__ . '/../app/Views/layout/footer.php';
