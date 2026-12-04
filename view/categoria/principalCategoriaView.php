<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h2 class="h3 fw-bold mb-1">Categorías</h2>
                <p class="text-muted mb-0">Clasificación y ubicación por pasillo en Biblioteca 4B.</p>
            </div>
            <a href="./new" class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i> Nueva Categoría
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
                                <th>Pasillo / Ubicación</th>
                                <th>Descripción</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($listCategories)) { ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">No hay categorías registradas.</td>
                                </tr>
                            <?php } ?>
                            <?php foreach ($listCategories as $cat) { ?>
                                <tr>
                                    <td>#<?= $cat->getId() ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($cat->getName(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="badge bg-primary"><?= htmlspecialchars($cat->getAisle(), ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td class="small text-muted"><?= htmlspecialchars($cat->getDescription(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-end text-nowrap">
                                        <form method="post" action="./edit" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $cat->getId() ?>">
                                            <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                        </form>
                                        <form method="post" action="./delete" class="d-inline form-confirm-delete">
                                            <input type="hidden" name="id" value="<?= $cat->getId() ?>">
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
