<?php
class ControllerPrestamo extends Controller {
    private static ?ControllerPrestamo $instance = null;
    private RepositoryLibro $bookRepository;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->repository = new RepositoryPrestamo();
        $this->bookRepository = new RepositoryLibro();
    }

    protected function validate(object $object): bool {
        if ($object->getId() < 0) throw new Exception("El ID del préstamo no es válido.");
        if ($object->getBookId() <= 0) throw new Exception("Debes seleccionar un libro válido.");
        if (trim($object->getBorrowerName()) === "") throw new Exception("El nombre del solicitante es obligatorio.");
        if (!filter_var($object->getBorrowerEmail(), FILTER_VALIDATE_EMAIL)) {
            throw new Exception("El correo del solicitante no es válido.");
        }
        if ($object->getLoanDate() === "" || $object->getReturnDate() === "") {
            throw new Exception("Las fechas de préstamo y devolución son obligatorias.");
        }
        if ($object->getReturnDate() < $object->getLoanDate()) {
            throw new Exception("La fecha de devolución no puede ser anterior a la de préstamo.");
        }
        return true;
    }

    public function main(): void {
        $this->requireAuth();
        $listLoans = [];
        $errors = [];
        try {
            $listLoans = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/prestamo/principalPrestamoView.php");
    }

    public function new(): void {
        $this->requireAuth();
        $titleDlg = "Registrar Préstamo";
        $objLoan = new Prestamo();
        $listBooks = $this->bookRepository->getAll();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objLoan->setId((int)($_POST["id"] ?? 0));
                $objLoan->setBookId((int)($_POST["book_id"] ?? 0));
                $objLoan->setBorrowerName(trim($_POST["borrower_name"] ?? ""));
                $objLoan->setBorrowerEmail(trim($_POST["borrower_email"] ?? ""));
                $objLoan->setLoanDate($_POST["loan_date"] ?? date('Y-m-d'));
                $objLoan->setReturnDate($_POST["return_date"] ?? date('Y-m-d'));
                $objLoan->setStatus($_POST["status"] ?? "Activo");

                $this->save($objLoan);
                header("Location: ./main");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/prestamo/datosPrestamoView.php");
    }

    public function edit(): void {
        $this->requireAuth();
        $titleDlg = "Editar Préstamo";
        $objLoan = new Prestamo();
        $listBooks = $this->bookRepository->getAll();
        $errors = [];

        try {
            if (!empty($_POST["id"])) {
                $found = $this->getRepository()->getById((int)$_POST["id"]);
                if ($found !== null) {
                    $objLoan = $found;
                }
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/prestamo/datosPrestamoView.php");
    }

    public function delete(): void {
        $this->requireAuth();
        try {
            if (!empty($_POST["id"])) {
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al eliminar préstamo", ["error" => $ex->getMessage()]);
        }
        header("Location: ./main");
        exit;
    }
}
