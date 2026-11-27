<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h2 class="h3 fw-bold mb-1">Control de Préstamos</h2>
                <p class="text-muted mb-0">Registro de libros prestados y devueltos.</p>
            </div>
            <a href="./new" class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i> Nuevo Préstamo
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
                                <th>Libro</th>
                                <th>Solicitante</th>
                                <th>Correo</th>
                                <th>Préstamo</th>
                                <th>Devolución</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($listLoans)) { ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No hay préstamos registrados.</td>
                                </tr>
                            <?php } ?>
                            <?php foreach ($listLoans as $loan) {
                                $badgeClass = match ($loan->getStatus()) {
                                    "Devuelto" => "bg-success",
                                    "Vencido" => "bg-danger",
                                    default => "bg-warning text-dark",
                                };
                            ?>
                                <tr>
                                    <td>#<?= $loan->getId() ?></td>
                                    <td class="fw-semibold"><?= htmlspecialchars($loan->getBookTitle(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($loan->getBorrowerName(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($loan->getBorrowerEmail(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($loan->getLoanDate(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($loan->getReturnDate(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($loan->getStatus(), ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td class="text-end">
                                        <form method="post" action="./edit" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $loan->getId() ?>">
                                            <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                        </form>
                                        <form method="post" action="./delete" class="d-inline form-confirm-delete">
                                            <input type="hidden" name="id" value="<?= $loan->getId() ?>">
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
