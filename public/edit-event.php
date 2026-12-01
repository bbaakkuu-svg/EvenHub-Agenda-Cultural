<?php
require_once __DIR__ . '/../includes/auth.php';
requerirAutenticacion();
require_once __DIR__ . '/../config/config.php';

// ASIGNAMOS UNA IMAGEN SEGÚN LA CATEGORÍA
$imagenesCategorias = [
    'festivales' => '../assets/img/evento-festival-urbano.webp',
    'cineforum' => '../assets/img/evento-cineforum-juvenil.webp',
    'musica-directo' => '../assets/img/evento-musica-acustica.webp',
    'arte-urbano' => '../assets/img/evento-expo-arte-urbano.webp',
    'charlas-conferencias' => '../assets/img/evento-conferencia-sostenibilidad.webp',
];

// RECOGEMOS EL ID DEL EVENTO QUE QUEREMOS EDITAR
$id = $_GET["id"] ?? "";

// RECOGEMOS LOS MENSAJES DE CONFIRMACIÓN
$mensaje = $_SESSION["flash"] ?? "";
unset($_SESSION["flash"]);

$error = "";

// COMPROBAMOS SI HEMOS RECIBIDO UN ID
if ($id === "") {

    // SI NO HAY ID, CONSULTAMOS TODOS LOS EVENTOS
    $sql = "SELECT
                eventos.id,
                eventos.titulo,
                eventos.fecha,
                eventos.hora,
                eventos.estado,
                categorias.nombre AS categoria,
                espacios_municipales.nombre AS espacio
            FROM eventos
            INNER JOIN categorias
                ON eventos.categoria_id = categorias.id
            INNER JOIN espacios_municipales
                ON eventos.espacio_id = espacios_municipales.id
            ORDER BY eventos.fecha, eventos.hora";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $eventos = $stmt->fetchAll();
} else {

    // SI HAY ID, COMPROBAMOS QUE SEA VÁLIDO
    if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
        die("El identificador del evento no es válido.");
    }

    // CONSULTAMOS LOS DATOS DEL EVENTO SELECCIONADO
    $sql = "SELECT * FROM eventos WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    $evento = $stmt->fetch();

    // COMPROBAMOS QUE EL EVENTO EXISTA
    if (!$evento) {
        die("El evento seleccionado no existe.");
    }

    // SI RECIBIMOS DATOS DEL FORMULARIO, LOS VALIDAMOS
    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        try {

            $categoria = $_POST["categoria"] ?? "";
            $espacioMunicipal = $_POST["espacioMunicipal"] ?? "";
            $titulo = trim($_POST["titulo"] ?? "");
            $descripcion = trim($_POST["descripcion"] ?? "");
            $fechaHora = $_POST["fechaHora"] ?? "";
            $aforo = $_POST["aforo"] ?? "";
            $precio = trim($_POST["precio"] ?? "");

            // COMPROBAMOS QUE LOS CAMPOS OBLIGATORIOS ESTÉN COMPLETOS
            $campos = [
                "Categoría" => $categoria,
                "Espacio municipal" => $espacioMunicipal,
                "Título" => $titulo,
                "Descripción" => $descripcion,
                "Fecha y hora" => $fechaHora,
                "Aforo" => $aforo
            ];

            foreach ($campos as $nombre => $valor) {
                if ($valor === "") {
                    throw new Exception("El campo $nombre es obligatorio.");
                }
            }

            // COMPROBAMOS QUE EL TÍTULO NO SUPERE LOS 150 CARACTERES
            $longitudTitulo = function_exists('mb_strlen') ? mb_strlen($titulo) : strlen($titulo);

            if ($longitudTitulo > 150) {
                throw new Exception("El título no puede superar los 150 caracteres.");
            }

            // COMPROBAMOS QUE EL PRECIO SEA VÁLIDO
            if ($precio === "") {
                throw new Exception("El precio del evento es obligatorio.");
            }

            if (
                !is_numeric($precio) ||
                $precio < 0 ||
                $precio > 9999.99
            ) {
                throw new Exception("El precio debe ser un número entre 0 y 9999.99 euros.");
            }

            // COMPROBAMOS QUE EL PRECIO NO TENGA MÁS DE DOS DECIMALES
            if (!preg_match('/^\d+(\.\d{1,2})?$/', $precio)) {
                throw new Exception("El precio no puede tener más de dos decimales.");
            }

            // COMPROBAMOS QUE LA FECHA Y HORA SEAN VÁLIDAS
            $fechaEvento = DateTime::createFromFormat('Y-m-d\TH:i', $fechaHora);

            if (!$fechaEvento || $fechaEvento->format('Y-m-d\TH:i') != $fechaHora) {
                throw new Exception("La fecha y hora introducidas no son válidas.");
            }

            // COMPROBAMOS QUE LA FECHA SEA FUTURA SI SE HA MODIFICADO
            $fechaOriginal = date(
                'Y-m-d\TH:i',
                strtotime($evento['fecha'] . ' ' . $evento['hora'])
            );

            $fechaActual = new DateTime();

            if ($fechaHora != $fechaOriginal && $fechaEvento < $fechaActual) {
                throw new Exception("No puedes cambiar la fecha a una fecha pasada.");
            }

            // SEPARAMOS LA FECHA Y LA HORA DEL EVENTO
            $fecha = $fechaEvento->format('Y-m-d');
            $hora = $fechaEvento->format('H:i:s');

            // COMPROBAMOS QUE LA CATEGORÍA SELECCIONADA EXISTA
            if (!filter_var($categoria, FILTER_VALIDATE_INT) || $categoria <= 0) {
                throw new Exception("La categoría seleccionada no es válida.");
            }

            $sql = "SELECT id, slug FROM categorias WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$categoria]);

            $resultadoCategoria = $stmt->fetch();

            if (!$resultadoCategoria) {
                throw new Exception("La categoría seleccionada no existe.");
            }

            // COMPROBAMOS QUE EL ESPACIO MUNICIPAL EXISTA
            if (!filter_var($espacioMunicipal, FILTER_VALIDATE_INT) || $espacioMunicipal <= 0) {
                throw new Exception("El espacio municipal seleccionado no es válido.");
            }

            $sql = "SELECT aforo_maximo FROM espacios_municipales WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$espacioMunicipal]);

            $resultadoEspacio = $stmt->fetch();

            if (!$resultadoEspacio) {
                throw new Exception("El espacio municipal seleccionado no existe.");
            }

            // COMPROBAMOS QUE EL AFORO SEA POSITIVO
            if (!filter_var($aforo, FILTER_VALIDATE_INT) || $aforo <= 0) {
                throw new Exception("El aforo debe ser un número entero mayor que cero.");
            }

            // COMPROBAMOS QUE EL AFORO NO SUPERE LA CAPACIDAD DEL ESPACIO
            if ($aforo > $resultadoEspacio["aforo_maximo"]) {
                throw new Exception(
                    "El aforo supera la capacidad máxima del espacio ("
                        . $resultadoEspacio["aforo_maximo"] . " personas)."
                );
            }

            // CONSERVAMOS LA IMAGEN SI NO CAMBIAMOS DE CATEGORÍA
            if ($categoria == $evento['categoria_id']) {

                $imagen = $evento['imagen_url'];
            } else {

                // SI CAMBIAMOS DE CATEGORÍA, ASIGNAMOS SU IMAGEN PREDETERMINADA
                $slugCategoria = $resultadoCategoria["slug"];

                if (!isset($imagenesCategorias[$slugCategoria])) {
                    throw new Exception("No hay una imagen predeterminada para esta categoría.");
                }

                $imagen = $imagenesCategorias[$slugCategoria];
            }

            // ACTUALIZAMOS LOS DATOS DEL EVENTO EN LA BASE DE DATOS
            $sql = "UPDATE eventos
                    SET categoria_id = ?,
                        espacio_id = ?,
                        titulo = ?,
                        descripcion = ?,
                        fecha = ?,
                        hora = ?,
                        aforo_total = ?,
                        precio = ?,
                        imagen_url = ?
                    WHERE id = ?";

            $pdo->beginTransaction();

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $categoria,
                $espacioMunicipal,
                $titulo,
                $descripcion,
                $fecha,
                $hora,
                $aforo,
                $precio,
                $imagen,
                $id
            ]);

            $pdo->commit();

            // GUARDAMOS EL MENSAJE DE ÉXITO Y REDIRIGIMOS
            $_SESSION["flash"] = "¡El evento se ha actualizado correctamente!";

            header("Location: edit-event.php?id=" . $id);
            exit;
        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $error = $e->getMessage();
        }
    }

    // CONSULTAMOS LAS CATEGORÍAS DISPONIBLES
    $sqlCategorias = "SELECT id, nombre FROM categorias ORDER BY nombre";
    $stmtCategorias = $pdo->prepare($sqlCategorias);
    $stmtCategorias->execute();
    $categorias = $stmtCategorias->fetchAll();

    // CONSULTAMOS LOS ESPACIOS MUNICIPALES DISPONIBLES
    $sqlEspacios = "SELECT id, nombre, aforo_maximo FROM espacios_municipales ORDER BY nombre";
    $stmtEspacios = $pdo->prepare($sqlEspacios);
    $stmtEspacios->execute();
    $espacios = $stmtEspacios->fetchAll();
}

require_once __DIR__ . '/../views/layout/header.php';
?>

<body>

    <?php if (empty($id)) { ?>

        <!-- LISTADO DE TODOS LOS EVENTOS -->
        <h1>Gestionar eventos</h1>

        <?php if ($mensaje != "") { ?>
            <p style="color: green;">
                <?= htmlspecialchars($mensaje) ?>
            </p>
        <?php } ?>

        <table class="table table-striped table-hover">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Fecha</th>
                    <th>Hora</th>
                    <th>Categoría</th>
                    <th>Espacio municipal</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($eventos as $eventoItem) { ?>

                    <tr>

                        <td><?= htmlspecialchars($eventoItem['id']) ?></td>
                        <td><?= htmlspecialchars($eventoItem['titulo']) ?></td>
                        <td><?= date('d/m/Y', strtotime($eventoItem['fecha'])) ?></td>
                        <td><?= substr($eventoItem['hora'], 0, 5) ?></td>
                        <td><?= htmlspecialchars($eventoItem['categoria']) ?></td>
                        <td><?= htmlspecialchars($eventoItem['espacio']) ?></td>
                        <td><?= htmlspecialchars($eventoItem['estado']) ?></td>

                        <td>
                            <a href="edit-event.php?id=<?= (int) $eventoItem['id'] ?>"
                                class="btn btn-primary btn-sm">
                                Editar
                            </a>

                            <a href="eliminar-evento.php?id=<?= $eventoItem['id'] ?>"
                                class="btn btn-danger btn-sm">
                                Eliminar
                            </a>
                        </td>

                    </tr>

                <?php } ?>

            </tbody>

        </table>

    <?php } else { ?>

        <!-- FORMULARIO PARA EDITAR EL EVENTO SELECCIONADO -->
        <h1>Editar evento</h1>

        <?php if ($error != "") { ?>
            <p style="color: red;">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php } ?>

        <?php if ($mensaje != "") { ?>
            <p style="color: green;">
                <?= htmlspecialchars($mensaje) ?>
            </p>
        <?php } ?>

        <form method="POST" action="edit-event.php?id=<?= $id ?>" data-validate="evento" novalidate>

            <!-- SELECCIONAMOS LA CATEGORÍA DEL EVENTO -->
            <label for="categoria">Categoría del evento:</label>

            <select name="categoria" id="categoria" required>

                <?php foreach ($categorias as $categoriaItem) { ?>

                    <option value="<?= $categoriaItem['id'] ?>"
                        <?= ($_POST['categoria'] ?? $evento['categoria_id']) == $categoriaItem['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($categoriaItem['nombre']) ?>
                    </option>

                <?php } ?>

            </select>

            <br><br>

            <!-- SELECCIONAMOS EL ESPACIO MUNICIPAL -->
            <label for="espacioMunicipal">Espacio del evento:</label>

            <select name="espacioMunicipal" id="espacioMunicipal" required>

                <?php foreach ($espacios as $espacioItem) { ?>

                    <option value="<?= $espacioItem['id'] ?>"
                        <?= ($_POST['espacioMunicipal'] ?? $evento['espacio_id']) == $espacioItem['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($espacioItem['nombre']) ?>
                        (Max: <?= $espacioItem['aforo_maximo'] ?> personas)
                    </option>

                <?php } ?>

            </select>

            <br><br>

            <!-- MODIFICAMOS EL TÍTULO -->
            <label for="titulo">Nombre del evento:</label>

            <input type="text" name="titulo" id="titulo"
                value="<?= htmlspecialchars($_POST['titulo'] ?? $evento['titulo']) ?>"
                maxlength="150" required>

            <br><br>

            <!-- MODIFICAMOS LA DESCRIPCIÓN -->
            <label for="descripcion">Descripción del evento:</label>

            <br>

            <textarea name="descripcion" id="descripcion" required><?= htmlspecialchars($_POST['descripcion'] ?? $evento['descripcion']) ?></textarea>

            <br><br>

            <!-- MODIFICAMOS LA FECHA Y LA HORA -->
            <label for="fechaHora">Fecha y hora:</label>

            <input type="datetime-local" name="fechaHora" id="fechaHora"
                value="<?= htmlspecialchars($_POST['fechaHora'] ?? date('Y-m-d\TH:i', strtotime($evento['fecha'] . ' ' . $evento['hora']))) ?>"
                data-original-date="<?= htmlspecialchars(date('Y-m-d\TH:i', strtotime($evento['fecha'] . ' ' . $evento['hora']))) ?>"
                required>

            <br><br>

            <!-- MODIFICAMOS EL AFORO -->
            <label for="aforo">Aforo del evento:</label>

            <input type="number" name="aforo" id="aforo" min="1"
                value="<?= htmlspecialchars($_POST['aforo'] ?? $evento['aforo_total']) ?>"
                required>

            <br><br>

            <!-- MODIFICAMOS EL PRECIO -->
            <label for="precio">Precio del evento (€):</label>

            <input type="number" name="precio" id="precio"
                min="0" max="9999.99" step="0.01"
                value="<?= htmlspecialchars($_POST['precio'] ?? $evento['precio']) ?>"
                required>

            <br><br>

            <button type="submit">Guardar cambios</button>

            <a href="edit-event.php" class="btn btn-secondary">
                Volver al listado
            </a>

        </form>

    <?php } ?>

</body>

<?php require_once __DIR__ . '/../views/layout/footer.php'; ?>