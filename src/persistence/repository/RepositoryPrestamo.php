<?php
class RepositoryPrestamo extends Repository {
    public function __construct() {
        $this->table = "loans";
    }

    public function getAll(): array {
        try {
            $sql = "SELECT l.*, b.title AS book_title
                    FROM {$this->table} l
                    INNER JOIN books b ON l.book_id = b.id
                    ORDER BY l.id DESC";
            $resultset = MyConnection::getInstance()->query($sql, []);
            $array = [];
            foreach ($resultset as $row) {
                $array[] = $this->toObject($row);
            }
            return $array;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error en getAll de préstamos", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }

    protected function toObject(array $row): Prestamo {
        $obj = new Prestamo();
        $obj->setId((int)$row["id"]);
        $obj->setBookId((int)$row["book_id"]);
        $obj->setBookTitle($row["book_title"] ?? "");
        $obj->setBorrowerName($row["borrower_name"]);
        $obj->setBorrowerEmail($row["borrower_email"]);
        $obj->setLoanDate($row["loan_date"]);
        $obj->setReturnDate($row["return_date"]);
        $obj->setStatus($row["status"]);
        return $obj;
    }

    protected function toArray(object $object): array {
        return [
            "id" => $object->getId(),
            "book_id" => $object->getBookId(),
            "borrower_name" => $object->getBorrowerName(),
            "borrower_email" => $object->getBorrowerEmail(),
            "loan_date" => $object->getLoanDate(),
            "return_date" => $object->getReturnDate(),
            "status" => $object->getStatus()
        ];
    }
}
