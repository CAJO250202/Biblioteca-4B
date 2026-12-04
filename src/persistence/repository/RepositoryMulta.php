<?php
class RepositoryMulta extends Repository {
    public function __construct() {
        $this->table = "fines";
    }

    public function getAll(): array {
        try {
            $sql = "SELECT f.*, l.borrower_name, b.title AS book_title
                    FROM {$this->table} f
                    INNER JOIN loans l ON f.loan_id = l.id
                    INNER JOIN books b ON l.book_id = b.id
                    ORDER BY f.id DESC";
            $resultset = MyConnection::getInstance()->query($sql, []);
            $array = [];
            foreach ($resultset as $row) {
                $array[] = $this->toObject($row);
            }
            return $array;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error en getAll de multas", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }

    protected function toObject(array $row): Multa {
        $obj = new Multa();
        $obj->setId((int)$row["id"]);
        $obj->setLoanId((int)$row["loan_id"]);
        $obj->setBorrowerName($row["borrower_name"] ?? "");
        $obj->setBookTitle($row["book_title"] ?? "");
        $obj->setAmount((float)$row["amount"]);
        $obj->setReason($row["reason"]);
        $obj->setStatus($row["status"]);
        $obj->setIssuedDate($row["issued_date"]);
        return $obj;
    }

    protected function toArray(object $object): array {
        return [
            "id" => $object->getId(),
            "loan_id" => $object->getLoanId(),
            "amount" => $object->getAmount(),
            "reason" => $object->getReason(),
            "status" => $object->getStatus(),
            "issued_date" => $object->getIssuedDate()
        ];
    }
}
