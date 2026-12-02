<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/Support/auth.php';
require_once __DIR__ . '/../../app/Support/helpers.php';
require_once __DIR__ . '/../../app/Models/Inscripcion.php';

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';
requerirAutenticacion(null, '../login.php');

if (!in_array($metodo, ['GET', 'POST'], true)) {
    header('Allow: GET, POST');
    http_response_code(405);
    exit;
}

$error = $_SESSION['flash_error'] ?? null;
$aviso = $_SESSION['flash_aviso'] ?? null;
unset($_SESSION['flash_error'], $_SESSION['flash_aviso']);
$csrfToken = generarTokenCsrf();

if ($metodo === 'POST') {
    if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $error = 'La sesión del formulario ha caducado. Recarga la página e inténtalo de nuevo.';
    } else {
        $idBruto = $_POST['inscripcion_id'] ?? null;
        $inscripcionId = is_string($idBruto) || is_int($idBruto)
            ? filter_var($idBruto, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;
        $accion = $_POST['accion'] ?? null;

        if ($inscripcionId === false || !in_array($accion, ['confirmar_pago', 'cancelar'], true)) {
            http_response_code(400);
            $error = 'La acción solicitada no es válida.';
        } else {
            try {
                if ($accion === 'confirmar_pago') {
                    Inscripcion::confirmarPagoPresencial((int) $inscripcionId);
                    $_SESSION['flash_aviso'] = 'El pago presencial se ha registrado y la reserva está confirmada.';
                } else {
                    Inscripcion::cancelarReservaPendiente((int) $inscripcionId);
                    $_SESSION['flash_aviso'] = 'La reserva se ha cancelado y sus plazas se han liberado.';
                }
                header('Location: pagos.php', true, 303);
                exit;
            } catch (DomainException $exception) {
                http_response_code(409);
                $error = $exception->getMessage();
            } catch (Throwable $exception) {
                error_log('[FLOCK Gestión de pagos] ' . $exception->getMessage());
                http_response_code(500);
                $error = 'No se pudo actualizar la reserva. Inténtalo de nuevo más tarde.';
            }
        }
    }
}

try {
    $reservasPendientes = Inscripcion::pagosPendientes();
} catch (Throwable $exception) {
    error_log('[FLOCK Gestión de pagos] ' . $exception->getMessage());
    http_response_code(500);
    $error = 'No se pudieron cargar las reservas pendientes.';
    $reservasPendientes = [];
}

$pageTitle = 'Gestión de pagos presenciales';
$activeNav = 'admin';
$basePath = '../';

require_once __DIR__ . '/../../app/Views/layout/header.php';
?>

<div class="container my-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h1 class="h3 fw-bold text-flock-primary mb-1">Gestión de pagos presenciales</h1>
            <p class="text-muted mb-0">Confirma los pagos en efectivo o cancela reservas que no se hayan completado.</p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary">Volver al panel</a>
    </div>

    <?php if ($aviso !== null): ?>
        <div class="alert alert-success" role="status"><?= e($aviso) ?></div>
    <?php endif; ?>
    <?php if ($error !== null): ?>
        <div class="alert alert-danger" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($reservasPendientes === []): ?>
        <div class="alert alert-info" role="status">No hay reservas pendientes de pago.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Reserva</th>
                        <th scope="col">Evento</th>
                        <th scope="col">Plazas e importe</th>
                        <th scope="col">Límite de pago</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservasPendientes as $reserva): ?>
                        <tr>
                            <td>
                                <strong><?= e($reserva['nombre_asistente']) ?></strong><br>
                                <small><?= e($reserva['email_asistente']) ?></small><br>
                                <small><?= e($reserva['telefono_asistente']) ?></small><br>
                                <small class="font-monospace"><?= e($reserva['localizador']) ?></small>
                            </td>
                            <td>
                                <strong><?= e($reserva['evento_titulo']) ?></strong><br>
                                <small><?= e(formatearFecha($reserva['evento_fecha'], $reserva['evento_hora'])) ?></small>
                            </td>
                            <td>
                                <?= (int) $reserva['plazas_reservadas'] ?> <?= (int) $reserva['plazas_reservadas'] === 1 ? 'plaza' : 'plazas' ?><br>
                                <strong><?= e(formatearPrecio($reserva['importe_total'])) ?></strong>
                            </td>
                            <td><?= e((new DateTimeImmutable((string) $reserva['fecha_limite_pago']))->format('d/m/Y H:i')) ?></td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    <form method="post">
                                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                        <input type="hidden" name="inscripcion_id" value="<?= (int) $reserva['id'] ?>">
                                        <input type="hidden" name="accion" value="confirmar_pago">
                                        <button type="submit" class="btn btn-success btn-sm">Registrar cobro en efectivo</button>
                                    </form>
                                    <form method="post">
                                        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">
                                        <input type="hidden" name="inscripcion_id" value="<?= (int) $reserva['id'] ?>">
                                        <input type="hidden" name="accion" value="cancelar">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Cancelar reserva</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../../app/Views/layout/footer.php'; ?>
