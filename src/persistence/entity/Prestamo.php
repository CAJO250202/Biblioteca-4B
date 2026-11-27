<?php
class Prestamo {
    private int $id;
    private int $bookId;
    private string $bookTitle;
    private string $borrowerName;
    private string $borrowerEmail;
    private string $loanDate;
    private string $returnDate;
    private string $status;

    public function __construct() {
        $this->id = 0;
        $this->bookId = 0;
        $this->bookTitle = "";
        $this->borrowerName = "";
        $this->borrowerEmail = "";
        $this->loanDate = date('Y-m-d');
        $this->returnDate = date('Y-m-d', strtotime('+7 days'));
        $this->status = "Activo";
    }

    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id = $value; }

    public function getBookId(): int { return $this->bookId; }
    public function setBookId(int $value): void { $this->bookId = $value; }

    public function getBookTitle(): string { return $this->bookTitle; }
    public function setBookTitle(string $value): void { $this->bookTitle = $value; }

    public function getBorrowerName(): string { return $this->borrowerName; }
    public function setBorrowerName(string $value): void { $this->borrowerName = $value; }

    public function getBorrowerEmail(): string { return $this->borrowerEmail; }
    public function setBorrowerEmail(string $value): void { $this->borrowerEmail = $value; }

    public function getLoanDate(): string { return $this->loanDate; }
    public function setLoanDate(string $value): void { $this->loanDate = $value; }

    public function getReturnDate(): string { return $this->returnDate; }
    public function setReturnDate(string $value): void { $this->returnDate = $value; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $value): void { $this->status = $value; }
}
