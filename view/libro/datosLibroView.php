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
                        <input type="hidden" name="id" value="<?= $objBook->getId() ?>">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="isbn" class="form-label">ISBN</label>
                                <input type="text" id="isbn" name="isbn" class="form-control" value="<?= htmlspecialchars($objBook->getIsbn(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="category" class="form-label">Categoría</label>
                                <input type="text" id="category" name="category" class="form-control" value="<?= htmlspecialchars($objBook->getCategory(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="title" class="form-label">Título</label>
                                <input type="text" id="title" name="title" class="form-control" value="<?= htmlspecialchars($objBook->getTitle(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="author" class="form-label">Autor</label>
                                <input type="text" id="author" name="author" class="form-control" value="<?= htmlspecialchars($objBook->getAuthor(), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="year" class="form-label">Año</label>
                                <input type="number" id="year" name="year" class="form-control" min="1450" max="<?= date('Y') + 1 ?>" value="<?= $objBook->getYear() ?>" required>
                            </div>
                            <div class="col-md-3">
                                <label for="stock" class="form-label">Stock</label>
                                <input type="number" id="stock" name="stock" class="form-control" min="0" value="<?= $objBook->getStock() ?>" required>
                            </div>
                            <div class="col-12">
                                <label for="description" class="form-label">Descripción</label>
                                <textarea id="description" name="description" rows="3" class="form-control" required><?= htmlspecialchars($objBook->getDescription(), ENT_QUOTES, 'UTF-8') ?></textarea>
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
