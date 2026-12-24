<?php

declare(strict_types=1);

namespace App\Domains\SharedKernel\Infrastructure\Http;

use App\Domains\SharedKernel\Domain\Error\ConflictError;
use App\Domains\SharedKernel\Domain\Error\DomainError;
use App\Domains\SharedKernel\Domain\Error\FieldValidationError;
use App\Domains\SharedKernel\Domain\Error\NotFoundError;
use Illuminate\Http\JsonResponse;

final class DomainErrorRenderer
{
    public function render(DomainError $error): JsonResponse
    {
        $message = (string) __('errors.'.$error->errorCode, $error->context());
        $fieldErrors = $error instanceof FieldValidationError
            ? ['errors' => [$error->field => [$message]]]
            : [];

        return new JsonResponse(
            ['code' => $error->errorCode, 'message' => $message, ...$error->context(), ...$fieldErrors],
            $this->status($error),
        );
    }

    private function status(DomainError $error): int
    {
        return match (true) {
            $error instanceof NotFoundError => 404,
            $error instanceof ConflictError => 409,
            default => 422,
        };
    }
}
