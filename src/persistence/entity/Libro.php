<?php
class Libro {
    private int $id;
    private string $isbn;
    private string $title;
    private string $author;
    private string $category;
    private int $year;
    private int $stock;
    private string $description;

    public function __construct() {
        $this->id = 0;
        $this->isbn = "";
        $this->title = "";
        $this->author = "";
        $this->category = "";
        $this->year = (int)date('Y');
        $this->stock = 1;
        $this->description = "";
    }

    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id = $value; }

    public function getIsbn(): string { return $this->isbn; }
    public function setIsbn(string $value): void { $this->isbn = $value; }

    public function getTitle(): string { return $this->title; }
    public function setTitle(string $value): void { $this->title = $value; }

    public function getAuthor(): string { return $this->author; }
    public function setAuthor(string $value): void { $this->author = $value; }

    public function getCategory(): string { return $this->category; }
    public function setCategory(string $value): void { $this->category = $value; }

    public function getYear(): int { return $this->year; }
    public function setYear(int $value): void { $this->year = $value; }

    public function getStock(): int { return $this->stock; }
    public function setStock(int $value): void { $this->stock = $value; }

    public function getDescription(): string { return $this->description; }
    public function setDescription(string $value): void { $this->description = $value; }

    public function __toString(): string {
        return "[{$this->id}] {$this->title}";
    }
}
