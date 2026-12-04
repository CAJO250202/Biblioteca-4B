<?php
class RepositoryCategoria extends Repository {
    public function __construct() {
        $this->table = "categories";
    }

    protected function toObject(array $row): Categoria {
        $obj = new Categoria();
        $obj->setId((int)$row["id"]);
        $obj->setName($row["name"]);
        $obj->setAisle($row["aisle"]);
        $obj->setDescription($row["description"]);
        return $obj;
    }

    protected function toArray(object $object): array {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "aisle" => $object->getAisle(),
            "description" => $object->getDescription()
        ];
    }
}
