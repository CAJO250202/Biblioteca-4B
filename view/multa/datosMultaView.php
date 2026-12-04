<section class="py-5 bg-light">
    <div class="container">
        <div class="mx-auto" style="max-width: 640px;">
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
                        <input type="hidden" name="id" value="<?= $objFine->getId() ?>">

                        <div class="mb-3">
                            <label for="loan_id" class="form-label">Préstamo Asociado</label>
                            <select id="loan_id" name="loan_id" class="form-select" required>
                                <option value="">Selecciona un préstamo...</option>
                                <?php foreach ($listLoans as $loan) { ?>
                                    <option value="<?= $loan->getId() ?>" <?= $objFine->getLoanId() === $loan->getId() ? 'selected' : '' ?>>
                                        #<?= $loan->getId() ?> - <?= htmlspecialchars($loan->getBookTitle(), ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($loan->getBorrowerName(), ENT_QUOTES, 'UTF-8') ?>)
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="amount" class="form-label">Monto ($ MXN)</label>
                                <input type="number" step="0.01" min="1" id="amount" name="amount" class="form-control" value="<?= $objFine->getAmount() > 0 ? $objFine->getAmount() : '' ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="issued_date" class="form-label">Fecha de Emisión</label>
                                <input type="date" id="issued_date" name="issued_date" class="form-control" value="<?= htmlspecialchars($objFine->getIssuedDate(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="status" class="form-label">Estado</label>
                                <select id="status" name="status" class="form-select">
                                    <?php foreach (["Pendiente", "Pagada"] as $st) { ?>
                                        <option value="<?= $st ?>" <?= $objFine->getStatus() === $st ? 'selected' : '' ?>><?= $st ?></option>
                                    <?php } ?>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="reason" class="form-label">Motivo</label>
                                <input type="text" id="reason" name="reason" class="form-control" value="<?= htmlspecialchars($objFine->getReason(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="./main" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
