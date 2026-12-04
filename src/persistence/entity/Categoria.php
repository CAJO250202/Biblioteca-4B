<?php
class Categoria {
    private int $id;
    private string $name;
    private string $aisle;
    private string $description;

    public function __construct() {
        $this->id = 0;
        $this->name = "";
        $this->aisle = "";
        $this->description = "";
    }

    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id = $value; }

    public function getName(): string { return $this->name; }
    public function setName(string $value): void { $this->name = $value; }

    public function getAisle(): string { return $this->aisle; }
    public function setAisle(string $value): void { $this->aisle = $value; }

    public function getDescription(): string { return $this->description; }
    public function setDescription(string $value): void { $this->description = $value; }

    public function __toString(): string {
        return "[{$this->id}] {$this->name}";
    }
}
