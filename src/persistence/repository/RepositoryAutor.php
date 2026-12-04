<?php
class RepositoryAutor extends Repository {
    public function __construct() {
        $this->table = "authors";
    }

    protected function toObject(array $row): Autor {
        $obj = new Autor();
        $obj->setId((int)$row["id"]);
        $obj->setName($row["name"]);
        $obj->setNationality($row["nationality"]);
        $obj->setBirthYear((int)$row["birth_year"]);
        $obj->setBiography($row["biography"]);
        return $obj;
    }

    protected function toArray(object $object): array {
        return [
            "id" => $object->getId(),
            "name" => $object->getName(),
            "nationality" => $object->getNationality(),
            "birth_year" => $object->getBirthYear(),
            "biography" => $object->getBiography()
        ];
    }
}
