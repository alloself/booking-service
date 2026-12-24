<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Domain\Id;

use InvalidArgumentException;

abstract readonly class AggregateId
{
    private const string UUID = '/^[0-9a-f]{8}-(?:[0-9a-f]{4}-){3}[0-9a-f]{12}$/';

    final private function __construct(private string $value) {}

    final public static function fromString(string $value): static
    {
        $normalized = strtolower($value);

        if (preg_match(self::UUID, $normalized) !== 1) {
            throw new InvalidArgumentException('Expected a UUID.');
        }

        return new static($normalized);
    }

    final public function toString(): string
    {
        return $this->value;
    }

    final public function equals(self $other): bool
    {
        return $other instanceof static && $this->value === $other->value;
    }
}
