<?php

namespace Src\Shared\Domain\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GeneralJsonException extends Exception
{
    protected $code = 500;

    /**
     * Render the exception into an Json response.
     */
    public function render(Request $request): JsonResponse
    {
        return new JsonResponse([
            'status' => false,
            'message' => $this->getMessage(),
        ], $this->getCode());
    }
}
