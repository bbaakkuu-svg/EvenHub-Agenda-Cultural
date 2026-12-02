<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/Support/auth.php';
require_once __DIR__ . '/../app/Support/helpers.php';
require_once __DIR__ . '/../app/Models/Evento.php';
require_once __DIR__ . '/../app/Models/Inscripcion.php';

iniciarSesionSegura();

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if (!in_array($metodo, ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    http_response_code(405);
    exit;
}

$idBruto = $metodo === 'POST' ? ($_POST['evento_id'] ?? null) : ($_GET['evento_id'] ?? null);
$eventoId = is_string($idBruto) || is_int($idBruto)
    ? filter_var($idBruto, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
    : false;

if ($eventoId === false || $eventoId === null) {
    mostrar404('El evento solicitado no es válido.');
}

try {
    $evento = Evento::obtenerPorId((int) $eventoId);
} catch (PDOException $ex) {
    error_log('[FLOCK Inscripción] Error al consultar el evento: ' . $ex->getMessage());
    http_response_code(500);
    require __DIR__ . '/../app/Views/errors/database-unavailable.php';
    exit;
}

if ($evento === null) {
    mostrar404('El evento solicitado no existe.');
}

$plazasDisponibles = max(0, (int) $evento['plazas_disponibles']);
$inicioEvento = new DateTimeImmutable($evento['fecha'] . ' ' . ($evento['hora'] ?? '00:00:00'));
$eventoReservable = $evento['estado'] === 'activo'
    && $inicioEvento > new DateTimeImmutable()
    && $plazasDisponibles > 0;

$_SESSION['csrf_inscripcion'] ??= bin2hex(random_bytes(32));
$csrfToken = (string) $_SESSION['csrf_inscripcion'];
$errores = [];
$error = $eventoReservable ? null : 'Este evento no admite nuevas inscripciones.';
$longitudTexto = static function (string $valor): int {
    if (function_exists('mb_strlen')) {
        return mb_strlen($valor, 'UTF-8');
    }

    $longitud = preg_match_all('/./us', $valor);

    return $longitud === false ? strlen($valor) : $longitud;
};
$datos = [
    'nombre' => '',
    'email' => '',
    'telefono' => '',
    'plazas' => '1',
    'observaciones' => '',
];

if ($metodo === 'POST' && $eventoReservable) {
    foreach ($datos as $campo => $_valor) {
        $valor = $_POST[$campo] ?? '';
        $datos[$campo] = is_string($valor) ? trim($valor) : '';
    }

    $tokenEnviado = $_POST['csrf_token'] ?? '';
    if (!is_string($tokenEnviado) || !hash_equals($csrfToken, $tokenEnviado)) {
        http_response_code(403);
        $error = 'La sesión del formulario ha caducado. Recarga la página e inténtalo de nuevo.';
    } else {
        if ($longitudTexto($datos['nombre']) < 2
            || $longitudTexto($datos['nombre']) > 100
            || preg_match("/^[\\p{L}\\p{M}][\\p{L}\\p{M} .'-]{1,99}$/u", $datos['nombre']) !== 1) {
            $errores['nombre'] = 'Introduce un nombre de entre 2 y 100 caracteres, usando letras y espacios.';
        }

        if ($longitudTexto($datos['email']) > 120 || filter_var($datos['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errores['email'] = 'Introduce un correo electrónico válido (máximo 120 caracteres).';
        }

        $digitosTelefono = preg_match_all('/[0-9]/', $datos['telefono']);
        if ($longitudTexto($datos['telefono']) > 20
            || $digitosTelefono < 7
            || preg_match('/^\\+?[0-9\\s().-]{7,20}$/', $datos['telefono']) !== 1) {
            $errores['telefono'] = 'Introduce un teléfono válido con al menos 7 dígitos.';
        }

        $plazas = filter_var($datos['plazas'], FILTER_VALIDATE_INT);
        if ($plazas === false || $plazas < 1 || $plazas > 5) {
            $errores['plazas'] = 'Selecciona entre 1 y 5 plazas.';
        }

        if ($longitudTexto($datos['observaciones']) > 1000) {
            $errores['observaciones'] = 'Las observaciones no pueden superar los 1000 caracteres.';
        }

        if ($errores !== []) {
            http_response_code(422);
        } else {
            try {
                $reserva = Inscripcion::registrar(
                    (int) $eventoId,
                    $datos['nombre'],
                    $datos['email'],
                    $datos['telefono'],
                    (int) $plazas,
                    $datos['observaciones']
                );
                header(
                    'Location: confirmacion-inscripcion.php?localizador=' . rawurlencode($reserva['localizador']),
                    true,
                    303
                );
                exit;
            } catch (DomainException $ex) {
                http_response_code(409);
                $error = $ex->getMessage();
            } catch (PDOException $ex) {
                error_log('[FLOCK Inscripción] ' . $ex->getMessage());
                http_response_code(500);
                $error = 'No se pudo completar la inscripción. Inténtalo de nuevo más tarde.';
            } catch (Throwable $ex) {
                error_log('[FLOCK Inscripción] ' . $ex->getMessage());
                http_response_code(500);
                $error = 'No se pudo completar la inscripción. Inténtalo de nuevo más tarde.';
            }
        }
    }
}

$pageTitle = 'Inscripción a ' . $evento['titulo'];
$activeNav = 'eventos';
$basePath = '';

require_once __DIR__ . '/../app/Views/layout/header.php';
require __DIR__ . '/../app/Views/inscripciones/formulario.php';
require_once __DIR__ . '/../app/Views/layout/footer.php';
