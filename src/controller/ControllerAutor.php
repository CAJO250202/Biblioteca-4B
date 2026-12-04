<?php
class ControllerAutor extends Controller {
    private static ?ControllerAutor $instance = null;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->repository = new RepositoryAutor();
    }

    protected function validate(object $object): bool {
        if ($object->getId() < 0) throw new Exception("El ID del autor no es válido.");
        if (trim($object->getName()) === "") throw new Exception("El nombre del autor es obligatorio.");
        if (trim($object->getNationality()) === "") throw new Exception("La nacionalidad es obligatoria.");
        if ($object->getBirthYear() < 500 || $object->getBirthYear() > (int)date('Y')) {
            throw new Exception("El año de nacimiento no es válido.");
        }
        if (trim($object->getBiography()) === "") throw new Exception("La biografía es obligatoria.");
        return true;
    }

    public function main(): void {
        $this->requireAuth();
        $listAuthors = [];
        $errors = [];
        try {
            $listAuthors = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/autor/principalAutorView.php");
    }

    public function new(): void {
        $this->requireAuth();
        $titleDlg = "Agregar Autor";
        $objAuthor = new Autor();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objAuthor->setId((int)($_POST["id"] ?? 0));
                $objAuthor->setName(trim($_POST["name"] ?? ""));
                $objAuthor->setNationality(trim($_POST["nationality"] ?? ""));
                $objAuthor->setBirthYear((int)($_POST["birth_year"] ?? 1900));
                $objAuthor->setBiography(trim($_POST["biography"] ?? ""));

                $this->save($objAuthor);
                header("Location: ./main");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/autor/datosAutorView.php");
    }

    public function edit(): void {
        $this->requireAuth();
        $titleDlg = "Editar Autor";
        $objAuthor = new Autor();
        $errors = [];

        try {
            if (!empty($_POST["id"])) {
                $found = $this->getRepository()->getById((int)$_POST["id"]);
                if ($found !== null) {
                    $objAuthor = $found;
                }
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/autor/datosAutorView.php");
    }

    public function delete(): void {
        $this->requireAuth();
        try {
            if (!empty($_POST["id"])) {
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al eliminar autor", ["error" => $ex->getMessage()]);
        }
        header("Location: ./main");
        exit;
    }
}
