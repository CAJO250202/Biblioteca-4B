<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>
<section class="py-5 bg-light">
    <div class="container py-3 text-center">
        <h2 class="display-6 fw-bold mb-3">Biblioteca 4B</h2>
        <p class="lead text-muted mx-auto mb-4" style="max-width: 650px;">
            Sistema web para consultar el catálogo de libros y administrar préstamos de forma sencilla.
        </p>

        <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
            <a href="<?= $base ?>/libros/main" class="btn btn-primary px-4">
                <i class="fa-solid fa-book me-1"></i> Ver Catálogo
            </a>
            <?php if (empty($_SESSION["login"])) { ?>
                <a href="<?= $base ?>/user/login" class="btn btn-outline-secondary px-4">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar Sesión
                </a>
            <?php } else { ?>
                <a href="<?= $base ?>/prestamos/main" class="btn btn-outline-primary px-4">
                    <i class="fa-solid fa-clipboard-list me-1"></i> Ir a Préstamos
                </a>
            <?php } ?>
        </div>

        <div class="row g-4 text-start justify-content-center">
            <div class="col-md-6">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-3">Datos del Proyecto</h3>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><strong>Institución:</strong> Universidad Politécnica del Estado de Morelos</li>
                            <li class="mb-2"><strong>Carrera:</strong> TSU-DS</li>
                            <li class="mb-2"><strong>Asignatura:</strong> Aplicaciones Web</li>
                            <li class="mb-0">
                                <strong>GitHub:</strong>
                                <a href="https://github.com/CAJO250202/Biblioteca-4B.git" target="_blank" rel="noopener noreferrer">
                                    https://github.com/CAJO250202/Biblioteca-4B.git
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="h5 fw-bold mb-3">Integrantes</h3>
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><i class="fa-solid fa-user text-muted me-2"></i>Chavez Arreola Josue German</li>
                            <li class="mb-2"><i class="fa-solid fa-user text-muted me-2"></i>Nova Bahena Emiliano</li>
                            <li class="mb-0"><i class="fa-solid fa-user text-muted me-2"></i>Villatoro Trinidad Victoria</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
