<?php

namespace Domain\Employee\ValueObjects;

readonly class EmployeeId
{
    public function __construct(public string $value)
    {
        if (empty($this->value)) {
            throw new \InvalidArgumentException("Employee ID cannot be empty");
        }
    }

    public static function generate(): self
    {
        return new self(bin2hex(random_bytes(16)));
    }
}
