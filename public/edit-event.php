<?php
declare(strict_types=1);

require_once __DIR__ . '/../app/Support/auth.php';
requerirAutenticacion();
require_once __DIR__ . '/../app/Support/conexion.php';
require_once __DIR__ . '/../app/Support/helpers.php';
require_once __DIR__ . '/../app/Models/Inscripcion.php';

$pdo = obtenerConexion();

// ASIGNAMOS UNA IMAGEN SEGÚN LA CATEGORÍA
$imagenesCategorias = [
    'festivales' => 'assets/media/images/evento-festival-urbano.webp',
    'cineforum' => 'assets/media/images/evento-cineforum-juvenil.webp',
    'musica-directo' => 'assets/media/images/evento-musica-acustica.webp',
    'arte-urbano' => 'assets/media/images/evento-expo-arte-urbano.webp',
    'charlas-conferencias' => 'assets/media/images/evento-conferencia-sostenibilidad.webp',
];

// RECOGEMOS EL ID DEL EVENTO QUE QUEREMOS EDITAR
$id = $_GET["id"] ?? "";
$csrfToken = generarTokenCsrf();

// RECOGEMOS LOS MENSAJES DE CONFIRMACIÓN
$mensaje = $_SESSION["flash"] ?? "";
unset($_SESSION["flash"]);

$error = "";
$valorFormulario = static function (string $nombre, mixed $predeterminado): string {
    $valor = $_POST[$nombre] ?? $predeterminado;
    return is_scalar($valor) ? (string) $valor : (string) $predeterminado;
};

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
    if (!is_string($id) || !filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
        http_response_code(400);
        exit('El identificador del evento no es válido.');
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
        if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            $error = 'La sesión del formulario ha caducado. Recarga la página e inténtalo de nuevo.';
        } else {
            try {
            $leerCampo = static function (string $nombre): string {
                $valor = $_POST[$nombre] ?? '';
                if (!is_string($valor)) {
                    throw new InvalidArgumentException('Los datos del formulario no son válidos.');
                }

                return $valor;
            };

            $categoria = $leerCampo("categoria");
            $espacioMunicipal = $leerCampo("espacioMunicipal");
            $titulo = trim($leerCampo("titulo"));
            $descripcion = trim($leerCampo("descripcion"));
            $fechaHora = $leerCampo("fechaHora");
            $aforo = $leerCampo("aforo");
            $precio = trim($leerCampo("precio"));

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
                    throw new InvalidArgumentException("El campo $nombre es obligatorio.");
                }
            }

            // COMPROBAMOS QUE EL TÍTULO NO SUPERE LOS 150 CARACTERES
            $longitudTitulo = longitudTexto($titulo);

            if ($longitudTitulo > 150) {
                throw new InvalidArgumentException("El título no puede superar los 150 caracteres.");
            }

            // COMPROBAMOS QUE EL PRECIO SEA VÁLIDO
            if ($precio === "") {
                throw new InvalidArgumentException("El precio del evento es obligatorio.");
            }

            if (
                !is_numeric($precio) ||
                $precio < 0 ||
                $precio > 9999.99
            ) {
                throw new InvalidArgumentException("El precio debe ser un número entre 0 y 9999.99 euros.");
            }

            // COMPROBAMOS QUE EL PRECIO NO TENGA MÁS DE DOS DECIMALES
            if (!preg_match('/^\d+(\.\d{1,2})?$/', $precio)) {
                throw new InvalidArgumentException("El precio no puede tener más de dos decimales.");
            }

            // COMPROBAMOS QUE LA FECHA Y HORA SEAN VÁLIDAS
            $fechaEvento = DateTime::createFromFormat('Y-m-d\TH:i', $fechaHora);

            if (!$fechaEvento || $fechaEvento->format('Y-m-d\TH:i') != $fechaHora) {
                throw new InvalidArgumentException("La fecha y hora introducidas no son válidas.");
            }

            // COMPROBAMOS QUE LA FECHA SEA FUTURA SI SE HA MODIFICADO
            $fechaOriginal = date(
                'Y-m-d\TH:i',
                strtotime($evento['fecha'] . ' ' . $evento['hora'])
            );

            $fechaActual = new DateTime();

            if ($fechaHora != $fechaOriginal && $fechaEvento < $fechaActual) {
                throw new InvalidArgumentException("No puedes cambiar la fecha a una fecha pasada.");
            }

            // SEPARAMOS LA FECHA Y LA HORA DEL EVENTO
            $fecha = $fechaEvento->format('Y-m-d');
            $hora = $fechaEvento->format('H:i:s');

            // COMPROBAMOS QUE LA CATEGORÍA SELECCIONADA EXISTA
            if (!filter_var($categoria, FILTER_VALIDATE_INT) || $categoria <= 0) {
                throw new InvalidArgumentException("La categoría seleccionada no es válida.");
            }

            $sql = "SELECT id, slug FROM categorias WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$categoria]);

            $resultadoCategoria = $stmt->fetch();

            if (!$resultadoCategoria) {
                throw new InvalidArgumentException("La categoría seleccionada no existe.");
            }

            // COMPROBAMOS QUE EL ESPACIO MUNICIPAL EXISTA
            if (!filter_var($espacioMunicipal, FILTER_VALIDATE_INT) || $espacioMunicipal <= 0) {
                throw new InvalidArgumentException("El espacio municipal seleccionado no es válido.");
            }

            $sql = "SELECT aforo_maximo FROM espacios_municipales WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$espacioMunicipal]);

            $resultadoEspacio = $stmt->fetch();

            if (!$resultadoEspacio) {
                throw new InvalidArgumentException("El espacio municipal seleccionado no existe.");
            }

            // COMPROBAMOS QUE EL AFORO SEA POSITIVO
            if (!filter_var($aforo, FILTER_VALIDATE_INT) || $aforo <= 0) {
                throw new InvalidArgumentException("El aforo debe ser un número entero mayor que cero.");
            }

            // COMPROBAMOS QUE EL AFORO NO SUPERE LA CAPACIDAD DEL ESPACIO
            if ($aforo > $resultadoEspacio["aforo_maximo"]) {
                throw new InvalidArgumentException(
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
                    throw new InvalidArgumentException("No hay una imagen predeterminada para esta categoría.");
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
            $stmtBloqueo = $pdo->prepare('SELECT id FROM eventos WHERE id = ? FOR UPDATE');
            $stmtBloqueo->execute([$id]);
            if (!$stmtBloqueo->fetchColumn()) {
                throw new InvalidArgumentException('El evento seleccionado ya no existe.');
            }

            $plazasOcupadas = Inscripcion::plazasOcupadasPorEvento((int) $id);
            if ((int) $aforo < $plazasOcupadas) {
                throw new InvalidArgumentException(
                    "El aforo no puede ser menor que las {$plazasOcupadas} plazas ya reservadas."
                );
            }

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
            } catch (InvalidArgumentException $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $error = $e->getMessage();
            } catch (Throwable $e) {

                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                error_log('[FLOCK Editar Evento] ' . $e->getMessage());
                $error = 'No se pudo actualizar el evento. Inténtalo de nuevo más tarde.';
            }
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

$pageTitle = empty($id) ? 'Gestionar eventos' : 'Editar evento';
$activeNav = 'admin';
require_once __DIR__ . '/../app/Views/layout/header.php';
?>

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

                        <td><?= e((string) $eventoItem['id']) ?></td>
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

        <form method="POST" action="edit-event.php?id=<?= (int) $id ?>" data-validate="evento" novalidate>
            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

            <!-- SELECCIONAMOS LA CATEGORÍA DEL EVENTO -->
            <label for="categoria">Categoría del evento:</label>

            <select name="categoria" id="categoria" required>

                <?php foreach ($categorias as $categoriaItem) { ?>

                    <option value="<?= $categoriaItem['id'] ?>"
                        <?= $valorFormulario('categoria', $evento['categoria_id']) == $categoriaItem['id'] ? 'selected' : '' ?>>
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
                        <?= $valorFormulario('espacioMunicipal', $evento['espacio_id']) == $espacioItem['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($espacioItem['nombre']) ?>
                        (Max: <?= $espacioItem['aforo_maximo'] ?> personas)
                    </option>

                <?php } ?>

            </select>

            <br><br>

            <!-- MODIFICAMOS EL TÍTULO -->
            <label for="titulo">Nombre del evento:</label>

            <input type="text" name="titulo" id="titulo"
                value="<?= htmlspecialchars($valorFormulario('titulo', $evento['titulo'])) ?>"
                maxlength="150" required>

            <br><br>

            <!-- MODIFICAMOS LA DESCRIPCIÓN -->
            <label for="descripcion">Descripción del evento:</label>

            <br>

            <textarea name="descripcion" id="descripcion" required><?= htmlspecialchars($valorFormulario('descripcion', $evento['descripcion'])) ?></textarea>

            <br><br>

            <!-- MODIFICAMOS LA FECHA Y LA HORA -->
            <label for="fechaHora">Fecha y hora:</label>

            <input type="datetime-local" name="fechaHora" id="fechaHora"
                value="<?= htmlspecialchars($valorFormulario('fechaHora', date('Y-m-d\TH:i', strtotime($evento['fecha'] . ' ' . $evento['hora'])))) ?>"
                data-original-date="<?= htmlspecialchars(date('Y-m-d\TH:i', strtotime($evento['fecha'] . ' ' . $evento['hora']))) ?>"
                required>

            <br><br>

            <!-- MODIFICAMOS EL AFORO -->
            <label for="aforo">Aforo del evento:</label>

            <input type="number" name="aforo" id="aforo" min="1"
                value="<?= htmlspecialchars($valorFormulario('aforo', $evento['aforo_total'])) ?>"
                required>

            <br><br>

            <!-- MODIFICAMOS EL PRECIO -->
            <label for="precio">Precio del evento (€):</label>

            <input type="number" name="precio" id="precio"
                min="0" max="9999.99" step="0.01"
                value="<?= htmlspecialchars($valorFormulario('precio', $evento['precio'])) ?>"
                required>

            <br><br>

            <button type="submit">Guardar cambios</button>

            <a href="edit-event.php" class="btn btn-secondary">
                Volver al listado
            </a>

        </form>

    <?php } ?>

<?php require_once __DIR__ . '/../app/Views/layout/footer.php'; ?>