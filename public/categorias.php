<?php
declare(strict_types=1);

/**
 * Controlador de Categorías Culturales (public/categorias.php)
 * Muestra el catálogo de disciplinas artísticas de la agenda municipal.
 */

require_once __DIR__ . '/../app/Support/helpers.php';
require_once __DIR__ . '/../app/Models/Categoria.php';

$error = null;
$categorias = [];

try {
    $categorias = Categoria::listarConTotalEventos();
} catch (Throwable $ex) {
    error_log('[FLOCK-Categorias] ' . $ex->getMessage());
    $error = 'No fue posible cargar las categorías en este momento.';
    http_response_code(500);
}

$pageTitle = 'Categorías Culturales';
$activeNav = 'categorias';
$basePath  = '';

require_once __DIR__ . '/../app/Views/layout/header.php';
require __DIR__ . '/../app/Views/categorias/lista.php';
require_once __DIR__ . '/../app/Views/layout/footer.php';
