<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
            <div>
                <h2 class="h3 fw-bold mb-1">Control de Multas</h2>
                <p class="text-muted mb-0">Registro de sanciones por retraso o daño en préstamos.</p>
            </div>
            <a href="./new" class="btn btn-primary">
                <i class="fa-solid fa-plus me-1"></i> Nueva Multa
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
                                <th>Préstamo / Libro</th>
                                <th>Solicitante</th>
                                <th>Monto</th>
                                <th>Motivo</th>
                                <th>Fecha</th>
                                <th>Estado</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($listFines)) { ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">No hay multas registradas.</td>
                                </tr>
                            <?php } ?>
                            <?php foreach ($listFines as $fine) {
                                $badgeClass = $fine->getStatus() === "Pagada" ? "bg-success" : "bg-danger";
                            ?>
                                <tr>
                                    <td>#<?= $fine->getId() ?></td>
                                    <td class="fw-semibold">#<?= $fine->getLoanId() ?> - <?= htmlspecialchars($fine->getBookTitle(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($fine->getBorrowerName(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>$<?= number_format($fine->getAmount(), 2) ?></td>
                                    <td class="small text-muted"><?= htmlspecialchars($fine->getReason(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($fine->getIssuedDate(), ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($fine->getStatus(), ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td class="text-end text-nowrap">
                                        <form method="post" action="./edit" class="d-inline">
                                            <input type="hidden" name="id" value="<?= $fine->getId() ?>">
                                            <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                        </form>
                                        <form method="post" action="./delete" class="d-inline form-confirm-delete">
                                            <input type="hidden" name="id" value="<?= $fine->getId() ?>">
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
