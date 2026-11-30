<?php
require_once __DIR__ . '/../includes/auth.php';
requerirAutenticacion();
require_once __DIR__ . '/../config/config.php';

// RECOGEMOS EL ID DEL EVENTO
$id = $_GET["id"] ?? "";

// COMPROBAMOS QUE EL ID SEA VÁLIDO
if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    die("El identificador del evento no es válido.");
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
    die("El evento seleccionado no existe.");
}
// RECOGEMOS LOS POSIBLES ERRORES
$error = "";

// COMPROBAMOS SI SE HA ENVIADO EL FORMULARIO
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    try {

        // COMPROBAMOS QUE EL TOKEN RECIBIDO SEA CORRECTO
        if (
            !isset($_POST["token"]) ||
            !isset($_SESSION["token"]) ||
            !hash_equals($_SESSION["token"], $_POST["token"])
        ) {
            throw new Exception("La solicitud no es válida. Inténtalo de nuevo.");
        }

        // ELIMINAMOS EL EVENTO DE LA BASE DE DATOS
        $sql = "DELETE FROM eventos WHERE id = ?";

        $pdo->beginTransaction();

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        // COMPROBAMOS QUE SE HAYA ELIMINADO EL EVENTO
        if ($stmt->rowCount() != 1) {
            throw new Exception("No se ha podido eliminar el evento.");
        }

        $pdo->commit();

        // ELIMINAMOS EL TOKEN UTILIZADO
        unset($_SESSION["token"]);

        // GUARDAMOS EL MENSAJE DE CONFIRMACIÓN
        $_SESSION["flash"] = "¡El evento y sus inscripciones se han eliminado correctamente!";

        // VOLVEMOS AL LISTADO DE EVENTOS
        header("Location: edit-event.php");
        exit;
    } catch (Throwable $e) {

        // SI HAY ALGÚN ERROR, DESHACEMOS LA TRANSACCIÓN
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $error = $e->getMessage();
    }
}

// GENERAMOS EL TOKEN CSRF SI TODAVÍA NO EXISTE
if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../views/layout/header.php';
?>

<body>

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
    <form method="POST" action="eliminar-evento.php?id=<?= $evento['id'] ?>">

        <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['token']) ?>">

        <button type="submit" class="btn btn-danger">
            Confirmar eliminación
        </button>

        <a href="edit-event.php" class="btn btn-secondary">
            Cancelar
        </a>

    </form>

</body>

<?php require_once __DIR__ . '/../views/layout/footer.php'; ?>