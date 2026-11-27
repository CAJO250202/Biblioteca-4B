<?php
class Usuario {
    private int $id;
    private string $name;
    private string $phone;
    private string $email;
    private string $password;
    private string $role;

    public function __construct() {
        $this->id = 0;
        $this->name = "";
        $this->phone = "";
        $this->email = "";
        $this->password = "";
        $this->role = "Bibliotecario";
    }

    public function getId(): int { return $this->id; }
    public function setId(int $value): void { $this->id = $value; }

    public function getName(): string { return $this->name; }
    public function setName(string $value): void { $this->name = $value; }

    public function getPhone(): string { return $this->phone; }
    public function setPhone(string $value): void { $this->phone = $value; }

    public function getEmail(): string { return $this->email; }
    public function setEmail(string $value): void { $this->email = $value; }

    public function getPassword(): string { return $this->password; }
    public function setPassword(string $value): void { $this->password = $value; }

    public function getRole(): string { return $this->role; }
    public function setRole(string $value): void { $this->role = $value; }

    public function __toString(): string {
        return "[{$this->id}] {$this->name}";
    }
}
