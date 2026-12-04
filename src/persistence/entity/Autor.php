<?php
class Autor {
    private int $id;
    private string $name;
    private string $nationality;
    private int $birthYear;
    private string $biography;

    public function __construct() {
        $this->id = 0;
        $this->name = "";
        $this->nationality = "";
        $this->birthYear = 1900;
        $this->biography = "";
    }

    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id = $value; }

    public function getName(): string { return $this->name; }
    public function setName(string $value): void { $this->name = $value; }

    public function getNationality(): string { return $this->nationality; }
    public function setNationality(string $value): void { $this->nationality = $value; }

    public function getBirthYear(): int { return $this->birthYear; }
    public function setBirthYear(int $value): void { $this->birthYear = $value; }

    public function getBiography(): string { return $this->biography; }
    public function setBiography(string $value): void { $this->biography = $value; }

    public function __toString(): string {
        return "[{$this->id}] {$this->name}";
    }
}
