<?php
abstract class Controller {
    protected ?Repository $repository;

    public function getRepository(): Repository {
        return $this->repository;
    }

    protected abstract function validate(object $object): bool;

    protected function requireAuth(): void {
        if (!isset($_SESSION["login"]) || $_SESSION["login"] !== 1) {
            $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
            header("Location: " . $base . "/user/login");
            exit;
        }
    }

    public function save(object $object): bool {
        try {
            if ($this->validate($object)) {
                return $this->repository->save($object);
            }
            return false;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error al guardar registro", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }
}
