
<?php
/**
 * FLOCK — Agenda Cultural Municipal
 * Página de Inicio y Catálogo de Eventos (Punto de entrada web)
 */

require_once __DIR__ . '/../app/Support/helpers.php';
require_once __DIR__ . '/../app/Models/Evento.php';
require_once __DIR__ . '/../app/Models/EspacioMunicipal.php';

$pageTitle = 'Agenda Cultural y Calendario de Eventos';
$activeNav = 'home';

$eventosDestacados = [];
$errorCatalogo = null;
$mesActual = new DateTimeImmutable('first day of this month');
$mesSolicitado = $_GET['mes'] ?? null;
if (
    is_string($mesSolicitado)
    && preg_match('/^\d{4}-(0[1-9]|1[0-2])$/D', $mesSolicitado) === 1
    && (int) substr($mesSolicitado, 0, 4) >= 1
) {
    $mesParseado = DateTimeImmutable::createFromFormat('!Y-m', $mesSolicitado);
    if ($mesParseado !== false && $mesParseado->format('Y-m') === $mesSolicitado) {
        $mesActual = $mesParseado;
    }
}
$inicioCalendario = $mesActual->modify('-' . ((int) $mesActual->format('N') - 1) . ' days');
$eventosCalendario = [];
$eventosPorFecha = [];
$errorCalendario = null;
$espacios = [];
$errorEspacios = null;
try {
    $eventosDestacados = Evento::proximos(6);
} catch (Throwable $ex) {
    error_log('[FLOCK Inicio] ' . $ex->getMessage());
    $errorCatalogo = 'No se pudieron cargar los próximos eventos. Inténtalo de nuevo más tarde.';
    http_response_code(500);
}

try {
    $eventosCalendario = Evento::paraMes((int) $mesActual->format('Y'), (int) $mesActual->format('n'));
    foreach ($eventosCalendario as $eventoCalendario) {
        $eventosPorFecha[$eventoCalendario['fecha']][] = $eventoCalendario;
    }
} catch (Throwable $ex) {
    error_log('[FLOCK Calendario] ' . $ex->getMessage());
    $errorCalendario = 'No se pudo cargar el calendario del mes. Inténtalo de nuevo más tarde.';
    http_response_code(500);
}

try {
    $espacios = EspacioMunicipal::todos();
} catch (Throwable $ex) {
    error_log('[FLOCK Espacios] ' . $ex->getMessage());
    $errorEspacios = 'No se pudieron cargar los espacios municipales. Inténtalo de nuevo más tarde.';
    http_response_code(500);
}

require_once __DIR__ . '/../app/Views/layout/header.php';
?>

<div class="container">
    <!-- Hero Banner Institucional -->
    <section class="hero-banner p-4 p-md-5 mb-4 rounded-3 text-white bg-flock-primary border">
        <video class="hero-banner-video" id="homepage-hero-video" data-hero-video
               muted loop playsinline preload="none"
               poster="assets/media/images/evento-festival-urbano.webp"
               aria-hidden="true" tabindex="-1">
            <source src="assets/media/video/agenda-cultural-teaser.mp4" type="video/mp4">
        </video>
        <div class="hero-banner-content">
            <h1 class="display-5 fw-bold mb-3">Cultura en Villaverde de la Ribera</h1>
            <p class="lead mb-4 text-white-50">Explora la agenda cultural de nuestro municipio: festivales, cinefórum, música en directo, arte urbano y encuentros vecinales en nuestros espacios públicos.</p>
            <div class="d-flex flex-wrap flex-lg-nowrap gap-2">
                <a href="#catalogo" class="btn btn-outline-light btn-lg px-4">Ver Próximos Eventos</a>
                <a href="#calendario" class="btn btn-outline-light btn-lg px-4">Calendario del Mes</a>
                <?php if (isset($usuarioActual)): ?>
                    <a href="create-event.php" class="btn btn-outline-light btn-lg px-4">Crear evento</a>
                    <a href="edit-event.php" class="btn btn-outline-light btn-lg px-4">Gestionar eventos</a>
                <?php endif; ?>
            </div>
        </div>
        <button type="button" class="btn btn-sm btn-outline-light hero-banner-video-toggle"
                data-hero-video-toggle aria-controls="homepage-hero-video" hidden>
            Pausar video
        </button>
        <p class="visually-hidden" data-hero-video-status role="status" aria-live="polite" hidden></p>
    </section>

    <section class="home-media-section mb-5" aria-labelledby="home-media-title">
        <div class="mb-3">
            <h2 class="h3 fw-bold mb-1" id="home-media-title">Descubre el ambiente de la agenda</h2>
            <p class="text-muted mb-0">Escucha y mira un adelanto de las actividades culturales de Villaverde.</p>
        </div>
        <div class="row g-4">
            <div class="col-12 col-lg-5">
                <article class="card media-card h-100">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold">Sonido ambiente</h3>
                        <p class="text-muted fs-sm">Reproduce la música ambiental cuando quieras.</p>
                        <audio class="media-player" controls preload="metadata">
                            <source src="assets/media/audio/ambiente-cultural.mp3" type="audio/mpeg">
                            Tu navegador no puede reproducir este archivo de audio.
                        </audio>
                        <a class="small d-inline-block mt-2" href="assets/media/audio/ambiente-cultural.mp3">
                            Abrir el audio en una pestaña nueva
                        </a>
                    </div>
                </article>
            </div>
            <div class="col-12 col-lg-7">
                <article class="card media-card h-100">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold">Momentos de la agenda</h3>
                        <figure class="home-media-animation mb-0">
                            <picture>
                                <source media="(prefers-reduced-motion: reduce)"
                                        srcset="assets/media/images/agenda-cultural-animacion-poster.webp">
                                <img src="assets/media/images/agenda-cultural-animacion.gif"
                                     alt="Secuencia de fotografías de un festival, un micrófono, una exposición y una sala de cine."
                                     width="320" height="213" loading="lazy">
                            </picture>
                            <figcaption class="small text-muted mt-2">
                                Montaje breve de fotografías de actividades culturales.
                            </figcaption>
                        </figure>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- Componente de Calendario Híbrido -->
    <section id="calendario" class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h2 class="h3 fw-bold mb-0">Calendario Cultural</h2>
                <p class="text-muted mb-0">Los días señalados enlazan a las actividades programadas.</p>
            </div>
        </div>

        <div class="calendar-container">
            <div class="calendar-header">
                <?php
                $meses = [
                    1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                    5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                    9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre',
                ];
                $mesAnterior = $mesActual->modify('-1 month');
                $mesSiguiente = $mesActual->modify('+1 month');
                ?>
                <h3 class="h5 fw-bold mb-0" id="calendar-month">
                    <?= e($meses[(int) $mesActual->format('n')]) ?> <?= e($mesActual->format('Y')) ?>
                </h3>
                <nav class="d-flex gap-2" aria-label="Navegación por meses del calendario">
                    <a class="btn btn-outline-secondary btn-sm"
                       href="?mes=<?= e($mesAnterior->format('Y-m')) ?>#calendario"
                       aria-label="Ir al mes anterior: <?= e($meses[(int) $mesAnterior->format('n')]) ?> <?= e($mesAnterior->format('Y')) ?>">
                        <i class="bi bi-chevron-left" aria-hidden="true"></i>
                        <span class="d-none d-sm-inline">Anterior</span>
                    </a>
                    <a class="btn btn-outline-secondary btn-sm"
                       href="?mes=<?= e($mesSiguiente->format('Y-m')) ?>#calendario"
                       aria-label="Ir al mes siguiente: <?= e($meses[(int) $mesSiguiente->format('n')]) ?> <?= e($mesSiguiente->format('Y')) ?>">
                        <span class="d-none d-sm-inline">Siguiente</span>
                        <i class="bi bi-chevron-right" aria-hidden="true"></i>
                    </a>
                </nav>
            </div>
            
            <?php if ($errorCalendario !== null): ?>
                <div class="alert alert-danger mb-0" role="alert"><?= e($errorCalendario) ?></div>
            <?php else: ?>
                <div class="calendar-grid">
                    <div class="calendar-day-header">Lun</div>
                    <div class="calendar-day-header">Mar</div>
                    <div class="calendar-day-header">Mié</div>
                    <div class="calendar-day-header">Jue</div>
                    <div class="calendar-day-header">Vie</div>
                    <div class="calendar-day-header">Sáb</div>
                    <div class="calendar-day-header">Dom</div>

                    <?php for ($dia = 0; $dia < 42; $dia++): ?>
                        <?php
                        $fechaCelda = $inicioCalendario->modify("+{$dia} days");
                        $claveFecha = $fechaCelda->format('Y-m-d');
                        $eventosDelDia = $eventosPorFecha[$claveFecha] ?? [];
                        $clases = 'calendar-day-cell';
                        if ($fechaCelda->format('m') !== $mesActual->format('m')) {
                            $clases .= ' text-muted';
                        }
                        ?>
                        <?php if ($eventosDelDia !== []): ?>
                            <?php
                            $titulos = implode(', ', array_column($eventosDelDia, 'titulo'));
                            $primerEvento = $eventosDelDia[0];
                            ?>
                            <a class="<?= e($clases) ?> has-events text-decoration-none"
                               href="evento.php?id=<?= (int) $primerEvento['id'] ?>"
                               title="<?= e($titulos) ?>"
                               aria-label="<?= e($fechaCelda->format('j') . ': ' . $titulos) ?>">
                                <span><?= e($fechaCelda->format('j')) ?></span>
                                <span class="event-dot"></span>
                            </a>
                        <?php else: ?>
                            <div class="<?= e($clases) ?>">
                                <span><?= e($fechaCelda->format('j')) ?></span>
                            </div>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Catálogo de Eventos Destacados -->
    <section id="catalogo" class="mb-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
            <div>
                <h2 class="h3 fw-bold mb-0">Próximas Actividades</h2>
                <p class="text-muted mb-0">Inscripción directa con reserva de plazas y aforos en tiempo real</p>
            </div>
            
            <!-- Barra de Filtros Tradicionales (GET) -->
            <form action="eventos.php" method="GET" class="d-flex flex-wrap gap-2">
                <select name="categoria" class="form-select form-select-sm" style="width: auto;">
                    <option value="">Todas las Categorías</option>
                    <option value="festivales">Festivales y Encuentros</option>
                    <option value="cineforum">Cinefórum y Audiovisual</option>
                    <option value="musica-directo">Música en Directo</option>
                    <option value="arte-urbano">Arte Urbano y Exposiciones</option>
                    <option value="charlas-conferencias">Charlas y Conferencias</option>
                </select>
                <button type="submit" class="btn btn-secondary btn-sm">Filtrar</button>
            </form>
        </div>

        <!-- Rejilla dinámica basada en la base de datos -->
        <div class="row g-4">
            <?php if ($errorCatalogo !== null): ?>
                <div class="col-12">
                    <div class="alert alert-danger mb-0" role="alert"><?= e($errorCatalogo) ?></div>
                </div>
            <?php elseif ($eventosDestacados === []): ?>
                <div class="col-12">
                    <p class="text-muted mb-0">No hay próximos eventos publicados.</p>
                </div>
            <?php else: ?>
            <?php foreach ($eventosDestacados as $evento): ?>
                <?php
                $idEvento = (int) $evento['id'];
                $aforo = (int) $evento['aforo_total'];
                $ocupadas = (int) $evento['plazas_ocupadas'];
                $libres = max(0, $aforo - $ocupadas);
                $imgUrl = obtenerImagenEvento(
                    $evento['imagen_url'] ?? null,
                    $evento['categoria_slug'] ?? ''
                );
                ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <article class="event-card h-100">
                        <div class="event-card-img-wrapper">
                            <img src="<?= e($imgUrl) ?>" alt="<?= e($evento['titulo']) ?>" class="event-card-img">
                            <div class="position-absolute bottom-0 end-0 p-3">
                                <span class="badge-price"><?= e(formatearPrecio($evento['precio'])) ?></span>
                            </div>
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <h3 class="h5 fw-bold mb-2"><?= e($evento['titulo']) ?></h3>
                            <div class="fs-xs text-secondary mb-3 d-flex flex-column gap-1">
                                <span>📅 <strong><?= e(formatearFecha($evento['fecha'], $evento['hora'])) ?></strong></span>
                                <span>📍 <?= e($evento['espacio_nombre']) ?></span>
                                <span>👥 <strong><?= $libres ?> plazas disponibles</strong> (de <?= $aforo ?>)</span>
                            </div>
                            <?php if ((float) $evento['precio'] > 0): ?>
                                <div class="alert alert-warning border-warning-subtle py-2 px-3 fs-sm mb-3" role="note">
                                    <i class="bi bi-cash-coin me-1" aria-hidden="true"></i>
                                    <strong>Pago en taquilla:</strong> plazo máximo de 24 h o hasta el inicio; si no se paga, se libera la plaza.
                                </div>
                            <?php else: ?>
                                <div class="alert alert-success border-success-subtle py-2 px-3 fs-sm mb-3" role="note">
                                    <i class="bi bi-check-circle me-1" aria-hidden="true"></i>
                                    <strong>Evento gratuito:</strong> confirmación inmediata.
                                </div>
                            <?php endif; ?>
                            <a href="evento.php?id=<?= $idEvento ?>" class="btn btn-event-details w-100 text-center mt-auto">
                                Detalles e Inscripción
                            </a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section id="espacios" class="mb-5">
        <div class="mb-4">
            <h2 class="h3 fw-bold mb-0">Espacios municipales</h2>
            <p class="text-muted mb-0">Recintos disponibles para la programación cultural del municipio.</p>
        </div>
        <?php if ($errorEspacios !== null): ?>
            <div class="alert alert-danger" role="alert"><?= e($errorEspacios) ?></div>
        <?php elseif ($espacios === []): ?>
            <p class="text-muted">No hay espacios municipales publicados.</p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($espacios as $espacio): ?>
                    <div class="col-12 col-md-6 col-lg-4">
                        <article class="card h-100">
                            <div class="card-body">
                                <h3 class="h5 card-title"><?= e($espacio['nombre']) ?></h3>
                                <p class="card-text text-muted"><?= e($espacio['direccion'] ?? '') ?></p>
                                <?php if (!empty($espacio['descripcion'])): ?>
                                    <p class="card-text"><?= e($espacio['descripcion']) ?></p>
                                <?php endif; ?>
                                <p class="card-text mb-0">
                                    <strong>Aforo máximo:</strong> <?= (int) $espacio['aforo_maximo'] ?> personas
                                </p>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require_once __DIR__ . '/../app/Views/layout/footer.php'; ?>
