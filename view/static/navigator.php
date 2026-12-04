<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand d-lg-none fw-bold" href="<?= $base ?>/">Biblioteca 4B</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/">
                        <i class="fa-solid fa-house me-1"></i> Inicio
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/libros/main">
                        <i class="fa-solid fa-book me-1"></i> Libros
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/autores/main">
                        <i class="fa-solid fa-feather me-1"></i> Autores
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/categorias/main">
                        <i class="fa-solid fa-tags me-1"></i> Categorías
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/prestamos/main">
                        <i class="fa-solid fa-clipboard-list me-1"></i> Préstamos
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/multas/main">
                        <i class="fa-solid fa-file-invoice-dollar me-1"></i> Multas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $base ?>/user/main">
                        <i class="fa-solid fa-users me-1"></i> Usuarios
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
