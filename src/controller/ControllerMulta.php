<?php
class ControllerMulta extends Controller {
    private static ?ControllerMulta $instance = null;
    private RepositoryPrestamo $loanRepository;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->repository = new RepositoryMulta();
        $this->loanRepository = new RepositoryPrestamo();
    }

    protected function validate(object $object): bool {
        if ($object->getId() < 0) throw new Exception("El ID de la multa no es válido.");
        if ($object->getLoanId() <= 0) throw new Exception("Debes seleccionar un préstamo válido.");
        if ($object->getAmount() <= 0) throw new Exception("El monto de la multa debe ser mayor a 0.");
        if (trim($object->getReason()) === "") throw new Exception("El motivo de la multa es obligatorio.");
        if ($object->getIssuedDate() === "") throw new Exception("La fecha de emisión es obligatoria.");
        return true;
    }

    public function main(): void {
        $this->requireAuth();
        $listFines = [];
        $errors = [];
        try {
            $listFines = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/multa/principalMultaView.php");
    }

    public function new(): void {
        $this->requireAuth();
        $titleDlg = "Registrar Multa";
        $objFine = new Multa();
        $listLoans = $this->loanRepository->getAll();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objFine->setId((int)($_POST["id"] ?? 0));
                $objFine->setLoanId((int)($_POST["loan_id"] ?? 0));
                $objFine->setAmount((float)($_POST["amount"] ?? 0));
                $objFine->setReason(trim($_POST["reason"] ?? ""));
                $objFine->setStatus($_POST["status"] ?? "Pendiente");
                $objFine->setIssuedDate($_POST["issued_date"] ?? date('Y-m-d'));

                $this->save($objFine);
                header("Location: ./main");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/multa/datosMultaView.php");
    }

    public function edit(): void {
        $this->requireAuth();
        $titleDlg = "Editar Multa";
        $objFine = new Multa();
        $listLoans = $this->loanRepository->getAll();
        $errors = [];

        try {
            if (!empty($_POST["id"])) {
                $found = $this->getRepository()->getById((int)$_POST["id"]);
                if ($found !== null) {
                    $objFine = $found;
                }
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/multa/datosMultaView.php");
    }

    public function delete(): void {
        $this->requireAuth();
        try {
            if (!empty($_POST["id"])) {
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al eliminar multa", ["error" => $ex->getMessage()]);
        }
        header("Location: ./main");
        exit;
    }
}
