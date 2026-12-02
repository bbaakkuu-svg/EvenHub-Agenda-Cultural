<?php
declare(strict_types=1);

/**
 * Funciones auxiliares y de seguridad.
 * FLOCK — Agenda Cultural Municipal
 */

/**
 * Escapa cadenas para prevenir ataques XSS al imprimir en HTML.
 */
function e(?string $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function longitudTexto(string $texto): int
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($texto, 'UTF-8');
    }

    $longitud = preg_match_all('/./us', $texto);
    return $longitud === false ? strlen($texto) : $longitud;
}

function limitarTexto(string $texto, int $maximo): string
{
    if ($maximo <= 0) {
        return '';
    }

    if (function_exists('mb_substr')) {
        return mb_substr($texto, 0, $maximo, 'UTF-8');
    }

    $longitud = preg_match_all('/./us', $texto, $caracteres);
    if ($longitud === false) {
        return substr($texto, 0, $maximo);
    }

    return implode('', array_slice($caracteres[0], 0, $maximo));
}

function generarTokenCsrf(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        throw new LogicException('La sesión debe estar iniciada para generar un token CSRF.');
    }

    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function validarTokenCsrf(mixed $token): bool
{
    return session_status() === PHP_SESSION_ACTIVE
        && is_string($token)
        && isset($_SESSION['csrf_token'])
        && is_string($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Formatea una fecha en formato MySQL (YYYY-MM-DD) al formato legible en español.
 * Opcionalmente concatena la hora (HH:MM).
 */
function formatearFecha(?string $fecha, ?string $hora = null): string
{
    if (empty($fecha)) {
        return 'Fecha por determinar';
    }

    $meses = [
        1 => 'enero', 2 => 'febrero', 3 => 'marzo', 4 => 'abril',
        5 => 'mayo', 6 => 'junio', 7 => 'julio', 8 => 'agosto',
        9 => 'septiembre', 10 => 'octubre', 11 => 'noviembre', 12 => 'diciembre'
    ];

    $timestamp = strtotime($fecha);
    if ($timestamp === false) {
        return (string) $fecha;
    }

    $dia = (int) date('j', $timestamp);
    $mes = (int) date('n', $timestamp);
    $ano = date('Y', $timestamp);

    $nombreMes = $meses[$mes] ?? date('F', $timestamp);
    $resultado = "{$dia} de {$nombreMes} de {$ano}";

    if (!empty($hora)) {
        $resultado .= ' — ' . substr($hora, 0, 5) . 'h';
    }

    return $resultado;
}

/**
 * Formatea el precio de un evento (0.00 => 'Gratuito', > 0 => '3,50 €').
 */
function formatearPrecio(mixed $precio): string
{
    if ($precio === null || $precio === '' || (float) $precio <= 0) {
        return 'Gratuito';
    }

    return number_format((float) $precio, 2, ',', '.') . ' €';
}

/**
 * Obtiene la ruta o URL pública de la imagen de un evento con fallback local temático.
 */
function obtenerImagenEvento(?string $imagen, string $categoriaSlug = ''): string
{
    if (!empty($imagen)) {
        if (str_starts_with($imagen, 'http://') || str_starts_with($imagen, 'https://')) {
            return $imagen;
        }

        $nombreArchivo = basename($imagen);
        $rutaPublica = __DIR__ . '/../../public/assets/media/images/' . $nombreArchivo;
        if (is_file($rutaPublica)) {
            return 'assets/media/images/' . rawurlencode($nombreArchivo);
        }
    }

    $fallbacks = [
        'festivales'           => 'evento-festival-urbano.webp',
        'cineforum'            => 'evento-cineforum-juvenil.webp',
        'musica-directo'       => 'evento-musica-acustica.webp',
        'arte-urbano'          => 'evento-expo-arte-urbano.webp',
        'charlas-conferencias' => 'evento-conferencia-sostenibilidad.webp',
    ];

    $nombreFallback = $fallbacks[$categoriaSlug] ?? 'evento-feria-fanzines.webp';

    return 'assets/media/images/' . rawurlencode($nombreFallback);
}
/**
 * Emite cabecera HTTP 404 y muestra una pantalla amigable de no encontrado.
 */
function mostrar404(string $mensaje = 'El recurso solicitado no existe o no está disponible.'): void
{
    http_response_code(404);
    $pageTitle = 'Página no encontrada';

    require_once __DIR__ . '/../Views/layout/header.php';
    ?>
    <div class="container my-5 text-center">
        <div class="display-1 text-muted mb-3 fw-bold">404</div>
        <h1 class="h3 fw-bold mb-2">Página o evento no encontrado</h1>
        <p class="text-muted mb-4"><?= e($mensaje) ?></p>
        <a href="eventos.php" class="btn btn-primary px-4">
            ← Volver a la agenda cultural
        </a>
    </div>
    <?php
    require_once __DIR__ . '/../Views/layout/footer.php';
    exit;
}

function mostrarErrorServidor(string $mensaje = 'No se pudo completar la solicitud. Inténtalo de nuevo más tarde.'): void
{
    http_response_code(500);
    $pageTitle = 'Servicio no disponible';
    $basePath = '';

    require_once __DIR__ . '/../Views/layout/header.php';
    ?>
    <div class="container my-5">
        <div class="alert alert-danger" role="alert">
            <h1 class="h4">Servicio temporalmente no disponible</h1>
            <p class="mb-0"><?= e($mensaje) ?></p>
        </div>
        <a href="index.php" class="btn btn-primary">Volver a la agenda</a>
    </div>
    <?php
    require_once __DIR__ . '/../Views/layout/footer.php';
    exit;
}