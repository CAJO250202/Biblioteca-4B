<?php
class ControllerCategoria extends Controller {
    private static ?ControllerCategoria $instance = null;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->repository = new RepositoryCategoria();
    }

    protected function validate(object $object): bool {
        if ($object->getId() < 0) throw new Exception("El ID de la categoría no es válido.");
        if (trim($object->getName()) === "") throw new Exception("El nombre de la categoría es obligatorio.");
        if (trim($object->getAisle()) === "") throw new Exception("El pasillo o ubicación es obligatorio.");
        if (trim($object->getDescription()) === "") throw new Exception("La descripción es obligatoria.");
        return true;
    }

    public function main(): void {
        $this->requireAuth();
        $listCategories = [];
        $errors = [];
        try {
            $listCategories = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/categoria/principalCategoriaView.php");
    }

    public function new(): void {
        $this->requireAuth();
        $titleDlg = "Agregar Categoría";
        $objCategory = new Categoria();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objCategory->setId((int)($_POST["id"] ?? 0));
                $objCategory->setName(trim($_POST["name"] ?? ""));
                $objCategory->setAisle(trim($_POST["aisle"] ?? ""));
                $objCategory->setDescription(trim($_POST["description"] ?? ""));

                $this->save($objCategory);
                header("Location: ./main");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/categoria/datosCategoriaView.php");
    }

    public function edit(): void {
        $this->requireAuth();
        $titleDlg = "Editar Categoría";
        $objCategory = new Categoria();
        $errors = [];

        try {
            if (!empty($_POST["id"])) {
                $found = $this->getRepository()->getById((int)$_POST["id"]);
                if ($found !== null) {
                    $objCategory = $found;
                }
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/categoria/datosCategoriaView.php");
    }

    public function delete(): void {
        $this->requireAuth();
        try {
            if (!empty($_POST["id"])) {
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al eliminar categoría", ["error" => $ex->getMessage()]);
        }
        header("Location: ./main");
        exit;
    }
}
