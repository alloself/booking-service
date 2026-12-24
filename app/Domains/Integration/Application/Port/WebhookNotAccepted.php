<?php

declare(strict_types=1);

namespace App\Domains\Integration\Application\Port;

use RuntimeException;

final class WebhookNotAccepted extends RuntimeException {}
