<?php
class ControllerUsuario extends Controller {
    private static ?ControllerUsuario $instance = null;

    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        $this->repository = new RepositoryUsuario();
    }

    protected function validate(object $object): bool {
        if ($object->getId() < 0) throw new Exception("El ID del usuario no es válido.");
        if (trim($object->getName()) === "") throw new Exception("Se debe proporcionar un nombre completo.");
        if (trim($object->getPhone()) === "") throw new Exception("Se debe proporcionar un teléfono.");
        if (!filter_var($object->getEmail(), FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Se debe proporcionar un correo electrónico válido.");
        }
        if ($object->getPassword() === "") throw new Exception("Se debe proporcionar una contraseña.");
        return true;
    }

    public function main(): void {
        $this->requireAuth();
        $listUser = [];
        $errors = [];
        try {
            $listUser = $this->getRepository()->getAll();
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/usuario/principalUsuarioView.php");
    }

    public function new(): void {
        $this->requireAuth();
        $titleDlg = "Registrar Nuevo Usuario";
        $objUser = new Usuario();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $id = (int)($_POST["id"] ?? 0);
                $objUser->setId($id);
                $objUser->setName(trim($_POST["name"] ?? ""));
                $objUser->setPhone(trim($_POST["phone"] ?? ""));
                $objUser->setEmail(trim($_POST["email"] ?? ""));
                $objUser->setRole(trim($_POST["role"] ?? "Bibliotecario"));

                $rawPassword = $_POST["password"] ?? "";
                if ($id === 0) {
                    if (strlen($rawPassword) < 6) {
                        throw new Exception("La contraseña debe tener al menos 6 caracteres.");
                    }
                    $objUser->setPassword(password_hash($rawPassword, PASSWORD_DEFAULT));
                } else {
                    if ($rawPassword !== "") {
                        $objUser->setPassword(password_hash($rawPassword, PASSWORD_DEFAULT));
                    } else {
                        $existing = $this->getRepository()->getById($id);
                        if ($existing === null) {
                            throw new Exception("Usuario no encontrado.");
                        }
                        $objUser->setPassword($existing->getPassword());
                    }
                }

                $this->save($objUser);
                header("Location: ./main");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/usuario/datosUsuarioView.php");
    }

    public function register(): void {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        if (isset($_SESSION["login"]) && $_SESSION["login"] === 1) {
            header("Location: " . $base . "/");
            exit;
        }

        $objUser = new Usuario();
        $errors = [];

        try {
            if (!empty($_POST)) {
                $objUser->setId(0);
                $objUser->setName(trim($_POST["name"] ?? ""));
                $objUser->setPhone(trim($_POST["phone"] ?? ""));
                $objUser->setEmail(trim($_POST["email"] ?? ""));
                $objUser->setRole("Bibliotecario");

                $rawPassword = $_POST["password"] ?? "";
                if (strlen($rawPassword) < 6) {
                    throw new Exception("La contraseña debe tener al menos 6 caracteres.");
                }
                if ($this->getRepository()->getByEmailOrName($objUser->getEmail()) !== null) {
                    throw new Exception("Ya existe una cuenta registrada con ese correo.");
                }
                $objUser->setPassword(password_hash($rawPassword, PASSWORD_DEFAULT));

                $this->save($objUser);
                header("Location: " . $base . "/user/login?registered=1");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/usuario/registerUsuarioView.php");
    }

    public function edit(): void {
        $this->requireAuth();
        $titleDlg = "Editar Usuario";
        $objUser = new Usuario();
        $errors = [];

        try {
            if (!empty($_POST["id"])) {
                $found = $this->getRepository()->getById((int)$_POST["id"]);
                if ($found !== null) {
                    $objUser = $found;
                }
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/usuario/datosUsuarioView.php");
    }

    public function delete(): void {
        $this->requireAuth();
        try {
            if (!empty($_POST["id"])) {
                $this->getRepository()->delete((int)$_POST["id"]);
            }
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al eliminar usuario", ["error" => $ex->getMessage()]);
        }
        header("Location: ./main");
        exit;
    }

    public function login(): void {
        $errors = [];
        $identifier = "";

        try {
            if (!empty($_POST)) {
                $identifier = trim($_POST["email"] ?? "");
                $password = $_POST["password"] ?? "";

                $user = $this->getRepository()->getByEmailOrName($identifier);
                if ($user === null) {
                    throw new Exception("No se encontró una cuenta con ese correo o usuario.");
                }
                if (!password_verify($password, $user->getPassword())) {
                    throw new Exception("Contraseña incorrecta.");
                }

                session_regenerate_id(true);
                $_SESSION["userId"] = $user->getId();
                $_SESSION["userName"] = $user->getName();
                $_SESSION["userEmail"] = $user->getEmail();
                $_SESSION["userRole"] = $user->getRole();
                $_SESSION["login"] = 1;

                $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
                header("Location: " . $base . "/prestamos/main");
                exit;
            }
        } catch (Exception $ex) {
            $errors[] = $ex->getMessage();
        }
        require_once("./view/usuario/loginUsuarioView.php");
    }

    public function logout(): void {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        header("Location: " . $base . "/");
        exit;
    }
}
