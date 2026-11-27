<?php
class RepositoryLibro extends Repository {
    public function __construct() {
        $this->table = "books";
    }

    protected function toObject(array $row): Libro {
        $obj = new Libro();
        $obj->setId((int)$row["id"]);
        $obj->setIsbn($row["isbn"]);
        $obj->setTitle($row["title"]);
        $obj->setAuthor($row["author"]);
        $obj->setCategory($row["category"]);
        $obj->setYear((int)$row["year"]);
        $obj->setStock((int)$row["stock"]);
        $obj->setDescription($row["description"]);
        return $obj;
    }

    protected function toArray(object $object): array {
        return [
            "id" => $object->getId(),
            "isbn" => $object->getIsbn(),
            "title" => $object->getTitle(),
            "author" => $object->getAuthor(),
            "category" => $object->getCategory(),
            "year" => $object->getYear(),
            "stock" => $object->getStock(),
            "description" => $object->getDescription()
        ];
    }
}
