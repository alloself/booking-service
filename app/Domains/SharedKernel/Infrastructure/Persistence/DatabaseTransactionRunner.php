<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Infrastructure\Persistence;

use App\Domains\SharedKernel\Application\Transaction\TransactionRunner;
use Closure;
use Illuminate\Database\ConnectionInterface;

final readonly class DatabaseTransactionRunner implements TransactionRunner
{
    public function __construct(private ConnectionInterface $connection) {}

    public function run(Closure $operation): mixed
    {
        return $this->connection->transaction($operation);
    }
}
