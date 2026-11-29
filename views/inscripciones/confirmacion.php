<?php
declare(strict_types=1);
?>

<div class="container my-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <section class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <div class="alert alert-success" role="status">
                        <h1 class="h3 fw-bold mb-1">Inscripción confirmada</h1>
                        <p class="mb-0">Guarda el código de referencia para consultar esta reserva.</p>
                    </div>

                    <dl class="row mb-4">
                        <dt class="col-sm-4">Código de referencia</dt>
                        <dd class="col-sm-8"><strong><?= e($inscripcion['localizador']) ?></strong></dd>

                        <dt class="col-sm-4">Evento</dt>
                        <dd class="col-sm-8"><?= e($inscripcion['evento_titulo']) ?></dd>

                        <dt class="col-sm-4">Fecha y hora</dt>
                        <dd class="col-sm-8"><?= e(formatearFecha($inscripcion['evento_fecha'], $inscripcion['evento_hora'])) ?></dd>

                        <dt class="col-sm-4">Lugar</dt>
                        <dd class="col-sm-8"><?= e($inscripcion['espacio_nombre']) ?></dd>

                        <dt class="col-sm-4">Asistente</dt>
                        <dd class="col-sm-8"><?= e($inscripcion['nombre_asistente']) ?></dd>

                        <dt class="col-sm-4">Correo</dt>
                        <dd class="col-sm-8"><?= e($inscripcion['email_asistente']) ?></dd>

                        <dt class="col-sm-4">Plazas</dt>
                        <dd class="col-sm-8"><?= (int) $inscripcion['plazas_reservadas'] ?></dd>
                    </dl>

                    <a href="evento.php?id=<?= (int) $inscripcion['evento_id'] ?>" class="btn btn-outline-primary">
                        Volver al evento
                    </a>
                </div>
            </section>
        </div>
    </div>
</div>
