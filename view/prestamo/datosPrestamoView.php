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
                        <input type="hidden" name="id" value="<?= $objLoan->getId() ?>">

                        <div class="mb-3">
                            <label for="book_id" class="form-label">Libro</label>
                            <select id="book_id" name="book_id" class="form-select" required>
                                <option value="">Selecciona un libro...</option>
                                <?php foreach ($listBooks as $book) { ?>
                                    <option value="<?= $book->getId() ?>" <?= $objLoan->getBookId() === $book->getId() ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8') ?> (Stock: <?= $book->getStock() ?>)
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="borrower_name" class="form-label">Nombre del Solicitante</label>
                                <input type="text" id="borrower_name" name="borrower_name" class="form-control" value="<?= htmlspecialchars($objLoan->getBorrowerName(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="borrower_email" class="form-label">Correo del Solicitante</label>
                                <input type="email" id="borrower_email" name="borrower_email" class="form-control" value="<?= htmlspecialchars($objLoan->getBorrowerEmail(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="loan_date" class="form-label">Fecha de Préstamo</label>
                                <input type="date" id="loan_date" name="loan_date" class="form-control" value="<?= htmlspecialchars($objLoan->getLoanDate(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="return_date" class="form-label">Fecha de Devolución</label>
                                <input type="date" id="return_date" name="return_date" class="form-control" value="<?= htmlspecialchars($objLoan->getReturnDate(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="status" class="form-label">Estado</label>
                                <select id="status" name="status" class="form-select">
                                    <?php foreach (["Activo", "Devuelto", "Vencido"] as $st) { ?>
                                        <option value="<?= $st ?>" <?= $objLoan->getStatus() === $st ? 'selected' : '' ?>><?= $st ?></option>
                                    <?php } ?>
                                </select>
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
