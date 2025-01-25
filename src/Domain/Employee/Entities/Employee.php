<?php

namespace Domain\Employee\Entities;

use Domain\Employee\ValueObjects\EmployeeId;
use Domain\Employee\ValueObjects\Email;

class Employee
{
    public function __construct(
        public readonly EmployeeId $id,
        private string $firstName,
        private string $lastName,
        public readonly Email $email,
        private string $status = 'active'
    ) {}

    // PHP 8.4 Property Hooks (simulated for now, as I don't have the PHP 8.4 parser here)
    /*
    public string $fullName {
        get => "{$this->firstName} {$this->lastName}";
    }

    public string $status {
        get => $this->status;
        set {
            if (!in_array($value, ['active', 'on_leave', 'terminated'])) {
                throw new \InvalidArgumentException("Invalid status: {$value}");
            }
            $this->status = $value;
        }
    }
    */

    // Traditional getters/setters until PHP 8.4 environment is fully ready
    public function getFullName(): string
    {
        return "{$this->firstName} {$this->lastName}";
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        if (!in_array($status, ['active', 'on_leave', 'terminated'])) {
            throw new \InvalidArgumentException("Invalid status: {$status}");
        }
        $this->status = $status;
    }
}
