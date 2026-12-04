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
                        <input type="hidden" name="id" value="<?= $objCategory->getId() ?>">

                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre de Categoría</label>
                            <input type="text" id="name" name="name" class="form-control" value="<?= htmlspecialchars($objCategory->getName(), ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="aisle" class="form-label">Pasillo / Ubicación</label>
                            <input type="text" id="aisle" name="aisle" class="form-control" placeholder="Ej. Pasillo A-1" value="<?= htmlspecialchars($objCategory->getAisle(), ENT_QUOTES, 'UTF-8') ?>" required>
                        </div>
                        <div class="mb-4">
                            <label for="description" class="form-label">Descripción</label>
                            <textarea id="description" name="description" rows="3" class="form-control" required><?= htmlspecialchars($objCategory->getDescription(), ENT_QUOTES, 'UTF-8') ?></textarea>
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
