
<?php
require_once __DIR__ . '/../app/Support/auth.php';
requerirAutenticacion();
require_once __DIR__ . '/../app/Support/conexion.php';
require_once __DIR__ . '/../app/Support/helpers.php';

$pdo = obtenerConexion();

// ASIGNAMOS UNA IMAGEN SEGÚN LA CATEGORÍA
$imagenesCategorias = [
    'festivales' => 'assets/media/images/evento-festival-urbano.webp',
    'cineforum' => 'assets/media/images/evento-cineforum-juvenil.webp',
    'musica-directo' => 'assets/media/images/evento-musica-acustica.webp',
    'arte-urbano' => 'assets/media/images/evento-expo-arte-urbano.webp',
    'charlas-conferencias' => 'assets/media/images/evento-conferencia-sostenibilidad.webp',
];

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


// VAMOS A RECOGER LOS DATOS QUE HEMOS INTRODUCIDO EN EL FORMULARIO
$error = "";
$mensaje = "";
$csrfToken = generarTokenCsrf();

$leerCampo = static function (string $nombre): string {
    $valor = $_POST[$nombre] ?? '';
    if (!is_string($valor)) {
        throw new InvalidArgumentException('Los datos del formulario no son válidos.');
    }

    return $valor;
};

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!validarTokenCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        $error = 'La sesión del formulario ha caducado. Recarga la página e inténtalo de nuevo.';
    } else {
        try {
        $categoria = $leerCampo("categoria");
        $espacioMunicipal = $leerCampo("espacioMunicipal");
        $titulo = trim($leerCampo("titulo"));
        $descripcion = trim($leerCampo("descripcion"));
        $fechaHora = $leerCampo("fechaHora");
        $aforo = $leerCampo("aforo");
        $precio = trim($leerCampo("precio"));

        // CREAMOS UN ARRAY CON LOS CAMPOS OBLIGATORIOS PARA COMPROBAR QUE NO ESTÉN VACÍOS
        $campos = [
            "Categoría" => $categoria,
            "Espacio municipal" => $espacioMunicipal,
            "Título" => $titulo,
            "Descripción" => $descripcion,
            "Fecha y hora" => $fechaHora,
            "Aforo" => $aforo
        ];

        foreach ($campos as $nombre => $valor) {
            if ($valor === '') {
                throw new InvalidArgumentException("El campo $nombre es obligatorio.");
            }
        }

        $longitudTitulo = longitudTexto($titulo);

        if ($longitudTitulo > 150) {
            throw new InvalidArgumentException("El título no puede superar los 150 caracteres.");
        }

        if (!filter_var($categoria, FILTER_VALIDATE_INT) || $categoria <= 0) {
            throw new InvalidArgumentException("La categoría seleccionada no es válida.");
        }

        if (!filter_var($espacioMunicipal, FILTER_VALIDATE_INT) || $espacioMunicipal <= 0) {
            throw new InvalidArgumentException("El espacio municipal seleccionado no es válido.");
        }

        if (!filter_var($aforo, FILTER_VALIDATE_INT) || $aforo <= 0) {
            throw new InvalidArgumentException("El aforo debe ser un número entero mayor que cero.");
        }

        // COMPROBAMOS QUE EL PRECIO SEA VÁLIDO
        if ($precio === "") {
            throw new InvalidArgumentException("El precio del evento es obligatorio.");
        }

        if (!is_numeric($precio) || $precio < 0 || $precio > 9999.99) {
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

        // COMPROBAMOS QUE EL EVENTO NO TENGA UNA FECHA PASADA
        $fechaActual = new DateTime();

        if ($fechaEvento < $fechaActual) {
            throw new InvalidArgumentException("No puedes crear un evento con una fecha pasada.");
        }

        // SEPARAMOS LA FECHA Y LA HORA DEL EVENTO
        $fecha = $fechaEvento->format('Y-m-d');
        $hora = $fechaEvento->format('H:i:s');

        // COMPROBAMOS QUE LA CATEGORÍA SELECCIONADA EXISTA
        $sql = "SELECT id, slug FROM categorias WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$categoria]);

        $resultadoCategoria = $stmt->fetch();

        if (!$resultadoCategoria) {
            throw new InvalidArgumentException("La categoría seleccionada no existe.");
        }

        // ASIGNAMOS LA IMAGEN CORRESPONDIENTE A LA CATEGORÍA
        $slugCategoria = $resultadoCategoria["slug"];

        if (!isset($imagenesCategorias[$slugCategoria])) {
            throw new InvalidArgumentException("No hay una imagen predeterminada para esta categoría.");
        }

        $imagen = $imagenesCategorias[$slugCategoria];

        // COMPROBAMOS QUE EL AFORO INTRODUCIDO NO EXCEDA DEL AFORO DEL ESPACIO SELECCIONADO
        $sql = "SELECT aforo_maximo FROM espacios_municipales WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$espacioMunicipal]);

        $resultado = $stmt->fetch();

        // COMPROBAMOS QUE EL ESPACIO MUNICIPAL EXISTA
        if (!$resultado) {
            throw new InvalidArgumentException("El espacio municipal seleccionado no existe.");
        }

        // COMPROBAMOS QUE EL AFORO NO SUPERE LA CAPACIDAD MÁXIMA
        if ($aforo > $resultado["aforo_maximo"]) {
            throw new InvalidArgumentException(
                "El aforo supera la capacidad máxima del espacio ("
                . $resultado["aforo_maximo"] . " personas)."
            );
        }

        // INSERTAMOS EL NUEVO EVENTO EN LA BASE DE DATOS
        $sql = "INSERT INTO eventos
                (categoria_id, espacio_id, titulo, descripcion, fecha, hora, aforo_total, precio, imagen_url)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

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
            $imagen
        ]);

        $_SESSION["flash"] = "¡El evento se ha creado correctamente!";
        header("Location: create-event.php");
        exit;

        } catch (InvalidArgumentException $e) {
            $error = $e->getMessage();
        } catch (Throwable $e) {
            error_log('[FLOCK Crear Evento] ' . $e->getMessage());
            $error = 'No se pudo crear el evento. Inténtalo de nuevo más tarde.';
        }
    }
}

if ($mensaje === "") {
    $mensaje = $_SESSION["flash"] ?? "";
    unset($_SESSION["flash"]);
}

$pageTitle = 'Crear evento';
$activeNav = 'admin';
require_once __DIR__ . '/../app/Views/layout/header.php';
?>

    <h1>Crear un evento</h1>

    <?php if ($error != ""): ?>
        <p style="color: red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <?php if ($mensaje != ""): ?>
        <p style="color: green;">
            <?= htmlspecialchars($mensaje) ?>
        </p>
    <?php endif; ?>

    <form method="POST" data-validate="evento" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

        <label for="categoria">Categoría del evento:</label>

        <select name="categoria" id="categoria" required>
            <option value="">Selecciona una categoría</option>

            <?php foreach ($categorias as $categoriaItem): ?>
                <option value="<?= $categoriaItem['id'] ?>"
                    <?= (isset($categoria) && $categoria == $categoriaItem['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($categoriaItem['nombre']) ?>
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <label for="espacioMunicipal">Espacio del evento:</label>

        <select name="espacioMunicipal" id="espacioMunicipal" required>
            <option value="">Selecciona un espacio</option>

            <?php foreach ($espacios as $espacioItem): ?>
                <option value="<?= $espacioItem['id'] ?>"
                    <?= (isset($espacioMunicipal) && $espacioMunicipal == $espacioItem['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($espacioItem['nombre']) ?>
                    (Max: <?= $espacioItem['aforo_maximo'] ?> personas)
                </option>
            <?php endforeach; ?>

        </select>

        <br><br>

        <label for="titulo">Nombre del evento:</label>
        <input type="text" name="titulo" id="titulo"
               value="<?= htmlspecialchars($titulo ?? '') ?>" maxlength="150" required>

        <br><br>

        <label for="descripcion">Descripción del evento:</label>
        <br>
        <textarea name="descripcion" id="descripcion" required><?= htmlspecialchars($descripcion ?? '') ?></textarea>

        <br><br>

        <label for="fechaHora">Fecha y hora:</label>
        <input type="datetime-local" name="fechaHora" id="fechaHora"
               value="<?= htmlspecialchars($fechaHora ?? '') ?>" required>

        <br><br>

        <label for="aforo">Aforo del evento:</label>
        <input type="number" name="aforo" id="aforo" min="1"
               value="<?= htmlspecialchars($aforo ?? '') ?>" required>

        <br><br>

        <label for="precio">Precio del evento (€):</label>
        <input type="number" name="precio" id="precio"
               min="0" max="9999.99" step="0.01"
               value="<?= htmlspecialchars($precio ?? '0') ?>" required>

        <br><br>

        <button type="submit">Crear evento</button>

    </form>

<?php require_once __DIR__ . '/../app/Views/layout/footer.php'; ?>
