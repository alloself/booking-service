<?php

declare(strict_types=1);

namespace App\Domains\Identity\Domain\User;

final readonly class PhoneNumber
{
    private function __construct(private string $value) {}

    public static function fromString(string $input): self
    {
        $digits = preg_replace('/\D+/', '', $input) ?? '';
        $isInternational = str_starts_with(trim($input), '+');

        return match (true) {
            $isInternational && preg_match('/^(7\d{10}|[1-689]\d{9,14})$/', $digits) === 1 => new self('+'.$digits),
            ! $isInternational && preg_match('/^[78]\d{10}$/', $digits) === 1 => new self('+7'.substr($digits, 1)),
            ! $isInternational && preg_match('/^\d{10}$/', $digits) === 1 => new self('+7'.$digits),
            default => throw new InvalidPhoneNumber,
        };
    }

    public function toString(): string
    {
        return $this->value;
    }
}
