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
                        <input type="hidden" name="id" value="<?= $objAuthor->getId() ?>">

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="name" class="form-label">Nombre Completo</label>
                                <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($objAuthor->getName(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-8">
                                <label for="nationality" class="form-label">Nacionalidad</label>
                                <input type="text" id="nationality" name="nationality" class="form-control" value="<?= htmlspecialchars($objAuthor->getNationality(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="birth_year" class="form-label">Año de Nacimiento</label>
                                <input type="number" id="birth_year" name="birth_year" class="form-control" min="500" max="<?= date('Y') ?>" value="<?= $objAuthor->getBirthYear() ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="biography" class="form-label">Biografía</label>
                                <textarea id="biography" name="biography" rows="3" class="form-control" required><?= htmlspecialchars($objAuthor->getBiography(), ENT_QUOTES, 'UTF-8') ?></textarea>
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
