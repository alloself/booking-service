<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Persistence;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * @property string $id
 * @property string $phone
 * @property string $first_name
 * @property string $last_name
 */
#[Table('users')]
#[Fillable(['id', 'phone', 'first_name', 'last_name'])]
final class UserRecord extends Authenticatable
{
    use HasUuids;

    public function getAuthPassword(): string
    {
        return '';
    }
}
