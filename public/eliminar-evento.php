<?php
require_once __DIR__ . '/../app/Support/auth.php';
requerirAutenticacion();
require_once __DIR__ . '/../app/Support/conexion.php';
require_once __DIR__ . '/../app/Support/helpers.php';

$pdo = obtenerConexion();

// RECOGEMOS EL ID DEL EVENTO
$id = $_GET["id"] ?? "";

// COMPROBAMOS QUE EL ID SEA VÁLIDO
if (!is_string($id) || !filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    http_response_code(400);
    exit('El identificador del evento no es válido.');
}

// CONSULTAMOS LOS DATOS DEL EVENTO
$sql = "SELECT
            eventos.id,
            eventos.titulo,
            eventos.fecha,
            eventos.hora,
            categorias.nombre AS categoria,
            espacios_municipales.nombre AS espacio
        FROM eventos
        INNER JOIN categorias
            ON eventos.categoria_id = categorias.id
        INNER JOIN espacios_municipales
            ON eventos.espacio_id = espacios_municipales.id
        WHERE eventos.id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$evento = $stmt->fetch();

// COMPROBAMOS QUE EL EVENTO EXISTA
if (!$evento) {
    http_response_code(404);
    exit('El evento seleccionado no existe.');
}
// RECOGEMOS LOS POSIBLES ERRORES
$error = "";
$csrfToken = generarTokenCsrf();

// COMPROBAMOS SI SE HA ENVIADO EL FORMULARIO
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $error = 'La sesión del formulario ha caducado. Recarga la página e inténtalo de nuevo.';
    } else {
        try {

        // ELIMINAMOS EL EVENTO DE LA BASE DE DATOS
        $sql = "DELETE FROM eventos WHERE id = ?";

        $pdo->beginTransaction();

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        // COMPROBAMOS QUE SE HAYA ELIMINADO EL EVENTO
        if ($stmt->rowCount() != 1) {
            throw new DomainException("No se ha podido eliminar el evento.");
        }

        $pdo->commit();

        // GUARDAMOS EL MENSAJE DE CONFIRMACIÓN
        $_SESSION["flash"] = "¡El evento y sus inscripciones se han eliminado correctamente!";

        // VOLVEMOS AL LISTADO DE EVENTOS
        header("Location: edit-event.php");
        exit;
        } catch (DomainException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = $e->getMessage();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log('[FLOCK Eliminar Evento] ' . $e->getMessage());
            $error = 'No se pudo eliminar el evento. Inténtalo de nuevo más tarde.';
        }
    }
}

$pageTitle = 'Eliminar evento';
$activeNav = 'admin';
require_once __DIR__ . '/../app/Views/layout/header.php';
?>

    <h1>Eliminar evento</h1>

    <h3>¿Estás seguro de que quieres eliminar este evento?</h3>
    <?php if ($error != "") { ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php } ?>
    <!-- MOSTRAMOS LOS DATOS DEL EVENTO ANTES DE ELIMINARLO -->
    <p>
        <strong>Título:</strong>
        <?= htmlspecialchars($evento['titulo']) ?>
    </p>

    <p>
        <strong>Fecha:</strong>
        <?= date('d/m/Y', strtotime($evento['fecha'])) ?>
    </p>

    <p>
        <strong>Hora:</strong>
        <?= substr($evento['hora'], 0, 5) ?>
    </p>

    <p>
        <strong>Categoría:</strong>
        <?= htmlspecialchars($evento['categoria']) ?>
    </p>

    <p>
        <strong>Espacio municipal:</strong>
        <?= htmlspecialchars($evento['espacio']) ?>
    </p>

    <p style="color: red;">
        Atención: también se eliminarán todas las inscripciones asociadas a este evento.
    </p>

    <!-- FORMULARIO PARA CONFIRMAR LA ELIMINACIÓN -->
    <form method="POST" action="eliminar-evento.php?id=<?= (int) $evento['id'] ?>">

        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

        <button type="submit" class="btn btn-danger">
            Confirmar eliminación
        </button>

        <a href="edit-event.php" class="btn btn-secondary">
            Cancelar
        </a>

    </form>

<?php require_once __DIR__ . '/../app/Views/layout/footer.php'; ?>