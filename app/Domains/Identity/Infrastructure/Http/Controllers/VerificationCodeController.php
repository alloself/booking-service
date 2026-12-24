<?php

declare(strict_types=1);

namespace App\Domains\Identity\Infrastructure\Http\Controllers;

use App\Domains\Identity\Application\PhoneVerification\PhoneVerification;
use App\Domains\Identity\Infrastructure\Http\Requests\SendCodeRequest;
use Illuminate\Http\Response;

final class VerificationCodeController
{
    public function store(SendCodeRequest $request, PhoneVerification $phoneVerification): Response
    {
        $phoneVerification->sendCode($request->phone());

        return response()->noContent();
    }
}
