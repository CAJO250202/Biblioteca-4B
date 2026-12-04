<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h2 class="h3 fw-bold mb-1">Autores</h2>
                <p class="text-muted mb-0">Catálogo de autores registrados en Biblioteca 4B.</p>
            </div>
            <a href="./new" class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i> Nuevo Autor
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
                                <th>Nacionalidad</th>
                                <th>Año Nacimiento</th>
                                <th>Biografía</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($listAuthors)) { ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">No hay autores registrados.</td>
                                </tr>
                            <?php } ?>
                            <?php foreach ($listAuthors as $author) { ?>
                                <tr>
                                    <td>#<?= $author->getId() ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($author->getName(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="badge bg-secondary"><?= htmlspecialchars($author->getNationality(), ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td><?= $author->getBirthYear() ?></td>
                                    <td class="small text-muted"><?= htmlspecialchars($author->getBiography(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-end text-nowrap">
                                        <form method="post" action="./edit" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $author->getId() ?>">
                                            <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                        </form>
                                        <form method="post" action="./delete" class="d-inline form-confirm-delete">
                                            <input type="hidden" name="id" value="<?= $author->getId() ?>">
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
