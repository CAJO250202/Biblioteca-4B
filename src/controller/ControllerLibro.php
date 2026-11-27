<?php
class ControllerLibro extends Controller {
    private static ?ControllerLibro $instance = null;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->repository = new RepositoryLibro();
    }

    protected function validate(object $object): bool {
        if ($object->getId() < 0) throw new Exception("El ID del libro no es válido.");
        if (trim($object->getIsbn()) === "") throw new Exception("El ISBN es obligatorio.");
        if (trim($object->getTitle()) === "") throw new Exception("El título es obligatorio.");
        if (trim($object->getAuthor()) === "") throw new Exception("El autor es obligatorio.");
        if (trim($object->getCategory()) === "") throw new Exception("La categoría es obligatoria.");
        if ($object->getYear() < 1450 || $object->getYear() > (int)date('Y') + 1) {
            throw new Exception("El año de publicación no es válido.");
        }
        if ($object->getStock() < 0) throw new Exception("El stock no puede ser negativo.");
        if (trim($object->getDescription()) === "") throw new Exception("La descripción es obligatoria.");
        return true;
    }

    public function main(): void {
        $listBooks = [];
        $errors = [];
        try {
            $listBooks = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/libro/principalLibroView.php");
    }

    public function new(): void {
        $this->requireAuth();
        $titleDlg = "Agregar Libro";
        $objBook = new Libro();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objBook->setId((int)($_POST["id"] ?? 0));
                $objBook->setIsbn(trim($_POST["isbn"] ?? ""));
                $objBook->setTitle(trim($_POST["title"] ?? ""));
                $objBook->setAuthor(trim($_POST["author"] ?? ""));
                $objBook->setCategory(trim($_POST["category"] ?? ""));
                $objBook->setYear((int)($_POST["year"] ?? date('Y')));
                $objBook->setStock((int)($_POST["stock"] ?? 1));
                $objBook->setDescription(trim($_POST["description"] ?? ""));

                $this->save($objBook);
                header("Location: ./main");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/libro/datosLibroView.php");
    }

    public function edit(): void {
        $this->requireAuth();
        $titleDlg = "Editar Libro";
        $objBook = new Libro();
        $errors = [];

        try {
            if (!empty($_POST["id"])) {
                $found = $this->getRepository()->getById((int)$_POST["id"]);
                if ($found !== null) {
                    $objBook = $found;
                }
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/libro/datosLibroView.php");
    }

    public function delete(): void {
        $this->requireAuth();
        try {
            if (!empty($_POST["id"])) {
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al eliminar libro", ["error" => $ex->getMessage()]);
        }
        header("Location: ./main");
        exit;
    }
}
