<?php
abstract class Repository {
    protected string $table;

    public function getAll(): array {
        try {
            $sql = "SELECT * FROM {$this->table} ORDER BY id DESC";
            $resultset = MyConnection::getInstance()->query($sql, []);
            $array = [];
            foreach ($resultset as $row) {
                $array[] = $this->toObject($row);
            }
            return $array;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error en getAll", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }

    public function getById(int $id): ?object {
        try {
            $sql = "SELECT * FROM {$this->table} WHERE id = :id";
            $resultset = MyConnection::getInstance()->query($sql, ["id" => $id]);
            if (empty($resultset)) {
                return null;
            }
            return $this->toObject($resultset[0]);
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error en getById", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }

    public function save(object $object): bool {
        try {
            $array = $this->toArray($object);
            $id = (int)($array["id"] ?? 0);

            if ($id === 0) {
                unset($array["id"]);
                $columns = array_keys($array);
                $colList = implode(", ", $columns);
                $paramList = ":" . implode(", :", $columns);
                $sql = "INSERT INTO {$this->table} ({$colList}) VALUES ({$paramList})";
            } else {
                $columns = array_keys($array);
                $setParts = [];
                foreach ($columns as $col) {
                    if ($col !== "id") {
                        $setParts[] = "{$col} = :{$col}";
                    }
                }
                $setClause = implode(", ", $setParts);
                $sql = "UPDATE {$this->table} SET {$setClause} WHERE id = :id";
            }

            $response = MyConnection::getInstance()->execute($sql, $array);
            return $response >= 0;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error en save", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }

    public function delete(int $id): bool {
        try {
            $sql = "DELETE FROM {$this->table} WHERE id = :id";
            $response = MyConnection::getInstance()->execute($sql, ["id" => $id]);
            return $response > 0;
        } catch (Exception $ex) {
            SimpleLogger::getInstance()->error("Error en delete", [
                "error" => $ex->getMessage(),
                "clase" => get_class($this)
            ]);
            throw $ex;
        }
    }

    abstract protected function toObject(array $row): object;
    abstract protected function toArray(object $object): array;
}
