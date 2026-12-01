</main>

<footer class="site-footer bg-flock-primary text-white py-4 mt-auto">
    <div class="container">
        <div class="row gy-3 align-items-center">
            <div class="col-12 col-md-6">
                <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-3">
                    <img src="<?= $basePath ?? '' ?>assets/brand/icono-escudo.webp"
                         alt="Escudo del Ayuntamiento de Villaverde de la Ribera"
                         width="56" height="56" class="flex-shrink-0">
                    <div class="text-start">
                        <p class="mb-1 fw-bold">Ayuntamiento de Villaverde de la Ribera</p>
                        <p class="mb-0 text-white-50 fs-sm">Concejalía de Cultura y Participación Ciudadana — Agenda Oficial FLOCK</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-6 text-center text-md-end">
                <p class="mb-1 text-white-50 fs-sm">Plataforma desarrollada para DWC, DWS y DIW</p>
                <p class="mb-0 fs-xs text-white-50">© <?= date('Y') ?> Todos los derechos reservados.</p>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 Bundle JS (Necesario exclusivamente para el botón colapsable en móviles) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

<!-- Scripts Propios de Interactividad (DWC) -->
<script src="<?= $basePath ?? '' ?>assets/js/cookies.js"></script>
<script src="<?= $basePath ?? '' ?>assets/js/validator.js"></script>
<script src="<?= $basePath ?? '' ?>assets/js/dom-interactions.js"></script>
<script src="<?= $basePath ?? '' ?>assets/js/EventAgendaManager.js"></script>
</body>
</html>