<section class="py-5 bg-light">
    <div class="container">
        <div class="mx-auto" style="max-width: 560px;">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h4 fw-bold mb-3"><?= htmlspecialchars($titleDlg, ENT_QUOTES, 'UTF-8') ?></h2>

                    <?php if (!empty($errors)) { ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error) { ?>
                                <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                            <?php } ?>
                        </div>
                    <?php } ?>

                    <form method="post" action="./new">
                        <input type="hidden" name="id" value="<?= $objUser->getId() ?>">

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
                        <div class="mb-3">
                            <label for="role" class="form-label">Rol</label>
                            <select id="role" name="role" class="form-select">
                                <?php foreach (["Administrador", "Bibliotecario"] as $role) { ?>
                                    <option value="<?= $role ?>" <?= $objUser->getRole() === $role ? 'selected' : '' ?>><?= $role ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label">
                                Contraseña <?= $objUser->getId() > 0 ? '(dejar vacío para conservar la actual)' : '' ?>
                            </label>
                            <input type="password" id="password" name="password" class="form-control" <?= $objUser->getId() === 0 ? 'required' : '' ?>>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="./main" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
