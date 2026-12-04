<?php
class Multa {
    private int $id;
    private int $loanId;
    private string $borrowerName;
    private string $bookTitle;
    private float $amount;
    private string $reason;
    private string $status;
    private string $issuedDate;

    public function __construct() {
        $this->id = 0;
        $this->loanId = 0;
        $this->borrowerName = "";
        $this->bookTitle = "";
        $this->amount = 0.0;
        $this->reason = "";
        $this->status = "Pendiente";
        $this->issuedDate = date('Y-m-d');
    }

    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id = $value; }

    public function getLoanId(): int { return $this->loanId; }
    public function setLoanId(int $value): void { $this->loanId = $value; }

    public function getBorrowerName(): string { return $this->borrowerName; }
    public function setBorrowerName(string $value): void { $this->borrowerName = $value; }

    public function getBookTitle(): string { return $this->bookTitle; }
    public function setBookTitle(string $value): void { $this->bookTitle = $value; }

    public function getAmount(): float { return $this->amount; }
    public function setAmount(float $value): void { $this->amount = $value; }

    public function getReason(): string { return $this->reason; }
    public function setReason(string $value): void { $this->reason = $value; }

    public function getStatus(): string { return $this->status; }
    public function setStatus(string $value): void { $this->status = $value; }

    public function getIssuedDate(): string { return $this->issuedDate; }
    public function setIssuedDate(string $value): void { $this->issuedDate = $value; }
}
