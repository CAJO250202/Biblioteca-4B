<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>
<header class="bg-dark text-white py-3 border-bottom border-primary border-3">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <img src="<?= $base ?>/resources/imagenes/logo_upemor.jpeg" alt="Logo UPEMOR" class="rounded bg-white p-1" style="height: 48px; width: auto;">
            <h1 class="h4 mb-0 fw-bold">Biblioteca 4B</h1>
        </div>
        <div>
            <?php if (empty($_SESSION["login"])) { ?>
                <a href="<?= $base ?>/user/login" class="btn btn-sm btn-outline-light">
                    <i class="fa-solid fa-right-to-bracket me-1"></i> Iniciar Sesión
                </a>
            <?php } else {
                $username = htmlspecialchars($_SESSION["userName"], ENT_QUOTES, 'UTF-8');
            ?>
                <a href="<?= $base ?>/user/logout" class="btn btn-sm btn-outline-warning">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> <?= $username ?> | Salir
                </a>
            <?php } ?>
        </div>
    </div>
</header>
