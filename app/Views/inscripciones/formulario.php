<?php
declare(strict_types=1);
?>

<div class="container my-4">
    <nav class="mb-4" aria-label="Navegación de migas">
        <a href="evento.php?id=<?= (int) $evento['id'] ?>" class="btn btn-outline-secondary btn-sm">
            ← Volver al evento
        </a>
    </nav>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <section class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <h1 class="h3 fw-bold text-flock-primary mb-2">Inscripción a <?= e($evento['titulo']) ?></h1>
                    <p class="text-muted mb-4">
                        <?= e(formatearFecha($evento['fecha'], $evento['hora'])) ?>
                        · <?= e($evento['espacio_nombre']) ?>
                        · <?= $plazasDisponibles ?> plazas disponibles
                    </p>

                    <?php if ($error !== null): ?>
                        <div class="alert alert-warning" role="alert" aria-live="polite">
                            <?= e($error) ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($eventoReservable): ?>
                        <?php if ((float) $evento['precio'] > 0): ?>
                            <div class="alert alert-warning border-warning-subtle" role="note">
                                <h2 class="h6 fw-bold"><i class="bi bi-cash-coin me-1" aria-hidden="true"></i>Pago presencial requerido</h2>
                                <p class="mb-1">Cada plaza cuesta <?= e(formatearPrecio($evento['precio'])) ?>. La reserva retiene el aforo hasta 24 horas, como máximo hasta el inicio del evento.</p>
                                <p class="mb-0">Paga en efectivo en la taquilla municipal antes del límite indicado al terminar. Si vence el plazo, las plazas se liberan.</p>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-success border-success-subtle" role="note">
                                <i class="bi bi-check-circle me-1" aria-hidden="true"></i>
                                Evento gratuito: la reserva se confirma inmediatamente.
                            </div>
                        <?php endif; ?>
                        <form
                            action="inscribirse.php?evento_id=<?= (int) $evento['id'] ?>"
                            method="post"
                            data-validate="inscripcion"
                            novalidate
                        >
                            <input type="hidden" name="evento_id" value="<?= (int) $evento['id'] ?>">
                            <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>">

                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre y apellidos</label>
                                <input
                                    type="text"
                                    class="form-control <?= isset($errores['nombre']) ? 'is-invalid' : '' ?>"
                                    id="nombre"
                                    name="nombre"
                                    value="<?= e($datos['nombre']) ?>"
                                    minlength="2"
                                    maxlength="100"
                                    autocomplete="name"
                                    required
                                    <?= isset($errores['nombre']) ? 'aria-invalid="true"' : '' ?>
                                >
                                <?php if (isset($errores['nombre'])): ?>
                                    <div class="invalid-feedback"><?= e($errores['nombre']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Correo electrónico</label>
                                <input
                                    type="email"
                                    class="form-control <?= isset($errores['email']) ? 'is-invalid' : '' ?>"
                                    id="email"
                                    name="email"
                                    value="<?= e($datos['email']) ?>"
                                    maxlength="120"
                                    autocomplete="email"
                                    required
                                    <?= isset($errores['email']) ? 'aria-invalid="true"' : '' ?>
                                >
                                <?php if (isset($errores['email'])): ?>
                                    <div class="invalid-feedback"><?= e($errores['email']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input
                                    type="tel"
                                    class="form-control <?= isset($errores['telefono']) ? 'is-invalid' : '' ?>"
                                    id="telefono"
                                    name="telefono"
                                    value="<?= e($datos['telefono']) ?>"
                                    minlength="7"
                                    maxlength="20"
                                    pattern="\+?[0-9\s\(\).\-]{7,20}"
                                    autocomplete="tel"
                                    required
                                    <?= isset($errores['telefono']) ? 'aria-invalid="true"' : '' ?>
                                >
                                <?php if (isset($errores['telefono'])): ?>
                                    <div class="invalid-feedback"><?= e($errores['telefono']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="plazas" class="form-label">Número de plazas</label>
                                <input
                                    type="number"
                                    class="form-control <?= isset($errores['plazas']) ? 'is-invalid' : '' ?>"
                                    id="plazas"
                                    name="plazas"
                                    value="<?= e($datos['plazas']) ?>"
                                    data-max-plazas="<?= min(5, $plazasDisponibles) ?>"
                                    min="1"
                                    max="<?= min(5, $plazasDisponibles) ?>"
                                    step="1"
                                    required
                                    <?= isset($errores['plazas']) ? 'aria-invalid="true"' : '' ?>
                                >
                                <?php if (isset($errores['plazas'])): ?>
                                    <div class="invalid-feedback"><?= e($errores['plazas']) ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-4">
                                <label for="observaciones" class="form-label">Observaciones <span class="text-muted">(opcional)</span></label>
                                <textarea
                                    class="form-control <?= isset($errores['observaciones']) ? 'is-invalid' : '' ?>"
                                    id="observaciones"
                                    name="observaciones"
                                    rows="4"
                                    maxlength="1000"
                                    <?= isset($errores['observaciones']) ? 'aria-invalid="true"' : '' ?>
                                ><?= e($datos['observaciones']) ?></textarea>
                                <?php if (isset($errores['observaciones'])): ?>
                                    <div class="invalid-feedback"><?= e($errores['observaciones']) ?></div>
                                <?php endif; ?>
                            </div>

                            <button type="submit" class="btn btn-flock-accent w-100">
                                <?= (float) $evento['precio'] > 0 ? 'Solicitar reserva' : 'Confirmar inscripción gratuita' ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="eventos.php" class="btn btn-outline-primary">Volver a la agenda</a>
                    <?php endif; ?>
                </div>
            </section>
        </div>
    </div>
</div>
