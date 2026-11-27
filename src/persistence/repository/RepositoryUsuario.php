<?php
class RepositoryUsuario extends Repository {
    public function __construct() {
        $this->table = "users";
    }

    protected function toObject(array $row): Usuario {
        $obj = new Usuario();
        $obj->setId((int)$row["id"]);
        $obj->setName($row["name"]);
        $obj->setPhone($row["phone"]);
        $obj->setEmail($row["email"]);
        $obj->setPassword($row["password"]);
        $obj->setRole($row["role"] ?? "Bibliotecario");
        return $obj;
    }

    protected function toArray(object $object): array {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "phone" => $object->getPhone(),
            "email" => $object->getEmail(),
            "password" => $object->getPassword(),
            "role" => $object->getRole()
        ];
    }

    public function getByEmailOrName(string $identifier): ?Usuario {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE email = :email OR name = :name LIMIT 1";
            $resultset = MyConnection::getInstance()->query($sql, [
                "email" => $identifier,
                "name" => $identifier
            ]);
            if (empty($resultset)) {
                return null;
            }
            return $this->toObject($resultset[0]);
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error en getByEmailOrName", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }
}
