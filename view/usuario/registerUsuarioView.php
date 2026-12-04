<?php $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'); ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="mx-auto" style="max-width: 480px;">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 fw-bold text-center mb-3">Registrar Nuevo Usuario</h2>

                    <?php if (!empty($errors)) { ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error) { ?>
                                <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                            <?php } ?>
                        </div>
                    <?php } ?>

                    <form method="post" action="./register">
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre Completo</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($objUser->getName(), ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="phone" class="form-label">Teléfono</label>
                            <input type="text" id="phone" name="phone" class="form-control" value="<?= htmlspecialchars($objUser->getPhone(), ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo Electrónico</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?= htmlspecialchars($objUser->getEmail(), ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label">Contraseña (mínimo 6 caracteres)</label>
                            <input type="password" id="password" name="password" class="form-control" minlength="6" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">Crear Cuenta</button>
                            <a href="<?= $base ?>/user/login" class="btn btn-outline-secondary">Ya tengo cuenta</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
