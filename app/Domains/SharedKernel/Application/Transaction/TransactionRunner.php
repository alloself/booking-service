<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Application\Transaction;

use Closure;

interface TransactionRunner
{
    /**
     * @template TResult
     *
     * @param  Closure(): TResult  $operation
     * @return TResult
     */
    public function run(Closure $operation): mixed;
}
