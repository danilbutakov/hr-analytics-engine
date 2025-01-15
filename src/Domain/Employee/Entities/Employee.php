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

    /**
     * PHP 8.4 Property Hooks - demonstration of modern PHP features.
     */
    public string $fullName {
        get => "{$this->firstName} {$this->lastName}";
    }

    public string $currentStatus {
        get => $this->status;
        set {
            $allowed = ['active', 'on_leave', 'terminated'];
            if (!in_array($value, $allowed)) {
                throw new \InvalidArgumentException("Invalid status: {$value}. Allowed: " . implode(', ', $allowed));
            }
            $this->status = $value;
        }
    }
}
