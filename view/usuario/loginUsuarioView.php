<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="mx-auto" style="max-width: 420px;">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 fw-bold text-center mb-3">Iniciar Sesión</h2>

                    <?php if (isset($_GET['registered'])) { ?>
                        <div class="alert alert-success">
                            Cuenta registrada correctamente. Ya puedes iniciar sesión.
                        </div>
                    <?php } ?>

                    <?php if (!empty($errors)) { ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error) { ?>
                                <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                            <?php } ?>
                        </div>
                    <?php } ?>

                    <form method="post" action="./login">
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo o Usuario</label>
                            <input type="text" id="email" name="email" class="form-control" value="<?= htmlspecialchars($identifier, ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Entrar</button>
                            <a href="<?= $base ?>/user/register" class="btn btn-outline-primary">Registrar nuevo usuario</a>
                            <a href="<?= $base ?>/" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
