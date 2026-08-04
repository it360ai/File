<?php

namespace App\Http\Responses;

use App\Http\Responses\LoginResponse;
use Laravel\Fortify\Contracts\TwoFactorLoginResponse as TwoFactorLoginResponseContract;
use Symfony\Component\HttpFoundation\Response;

class TwoFactorLoginResponse implements TwoFactorLoginResponseContract
{
    public function __construct(private readonly LoginResponse $loginResponse) {}

    public function toResponse($request): Response
    {
        return $this->loginResponse->toResponse($request);
    }
}
