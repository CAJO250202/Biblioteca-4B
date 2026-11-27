<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h2 class="h3 fw-bold mb-1">Usuarios</h2>
                <p class="text-muted mb-0">Cuentas registradas en Biblioteca 4B.</p>
            </div>
            <a href="./new" class="btn btn-primary">
                <i class="fa-solid fa-user-plus me-1"></i> Nuevo Usuario
            </a>
        </div>

        <?php if (!empty($errors)) { ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error) { ?>
                    <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php } ?>
            </div>
        <?php } ?>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Correo</th>
                                <th>Teléfono</th>
                                <th>Rol</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($listUser as $user) { ?>
                                <tr>
                                    <td>#<?= $user->getId() ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($user->getName(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($user->getEmail(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($user->getPhone(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($user->getRole(), ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td class="text-end">
                                        <form method="post" action="./edit" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $user->getId() ?>">
                                            <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                        </form>
                                        <form method="post" action="./delete" class="d-inline form-confirm-delete">
                                            <input type="hidden" name="id" value="<?= $user->getId() ?>">
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
