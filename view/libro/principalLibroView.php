<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mx-auto mb-4" style="max-width: 700px;">
            <h2 class="h3 fw-bold mb-2">Catálogo de Libros</h2>
            <p class="text-muted">Consulta los libros registrados en Biblioteca 4B.</p>

            <div class="row justify-content-center align-items-center g-2 mt-3">
                <div class="col-md-7">
                    <input type="text" id="filter-books" class="form-control" placeholder="Buscar por título, autor o categoría...">
                </div>
                <?php if (isset($_SESSION["login"]) && $_SESSION["login"] === 1) { ?>
                    <div class="col-md-auto">
                        <a href="./new" class="btn btn-primary">
                            <i class="fa-solid fa-plus me-1"></i> Agregar Libro
                        </a>
                    </div>
                <?php } ?>
            </div>

            <?php if (!empty($errors)) { ?>
                <div class="alert alert-danger mt-3">
                    <?php foreach ($errors as $error) { ?>
                        <div><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php } ?>
                </div>
            <?php } ?>
        </div>

        <div class="row g-4" id="books-list">
            <?php if (empty($listBooks)) { ?>
                <div class="col-12 text-center text-muted py-4">
                    No hay libros registrados en el catálogo.
                </div>
            <?php } ?>

            <?php foreach ($listBooks as $book) {
                $title = htmlspecialchars($book->getTitle(), ENT_QUOTES, 'UTF-8');
                $author = htmlspecialchars($book->getAuthor(), ENT_QUOTES, 'UTF-8');
                $category = htmlspecialchars($book->getCategory(), ENT_QUOTES, 'UTF-8');
                $isbn = htmlspecialchars($book->getIsbn(), ENT_QUOTES, 'UTF-8');
                $desc = htmlspecialchars($book->getDescription(), ENT_QUOTES, 'UTF-8');
            ?>
                <div class="col-md-4 book-card" data-search="<?= strtolower($title . ' ' . $author . ' ' . $category) ?>">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="badge bg-primary"><?= $category ?></span>
                                <span class="badge <?= $book->getStock() > 0 ? 'bg-success' : 'bg-secondary' ?>">
                                    Stock: <?= $book->getStock() ?>
                                </span>
                            </div>
                            <h3 class="h5 fw-bold mb-1"><?= $title ?></h3>
                            <p class="text-muted small mb-2"><?= $author ?> (<?= $book->getYear() ?>)</p>
                            <p class="text-muted small flex-grow-1"><?= $desc ?></p>
                            <p class="small text-secondary mb-3"><strong>ISBN:</strong> <?= $isbn ?></p>

                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                <button type="button"
                                        class="btn btn-outline-primary btn-sm btn-book-info"
                                        data-title="<?= $title ?>"
                                        data-author="<?= $author ?>"
                                        data-isbn="<?= $isbn ?>"
                                        data-description="<?= $desc ?>">
                                    Ver
                                </button>

                                <?php if (isset($_SESSION["login"]) && $_SESSION["login"] === 1) { ?>
                                    <form method="post" action="./edit" class="d-inline">
                                        <input type="hidden" name="id" value="<?= $book->getId() ?>">
                                        <button type="submit" class="btn btn-outline-warning btn-sm">Editar</button>
                                    </form>
                                    <form method="post" action="./delete" class="d-inline form-confirm-delete">
                                        <input type="hidden" name="id" value="<?= $book->getId() ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Eliminar</button>
                                    </form>
                                <?php } ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
