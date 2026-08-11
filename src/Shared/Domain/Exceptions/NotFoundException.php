<?php

namespace Src\Shared\Domain\Exceptions;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\JsonResponse;

class NotFoundException extends Exception
{
    protected $code = Response::HTTP_NOT_FOUND;

    /**
     * Render the exception into an Json response.
     */
    public function render(Request $request): JsonResponse | Response
    {

        if(!$request->expectsJson()) {
            return response()->view('errors.404', ['message' => $this->getMessage()], $this->getCode());
        }

        return new JsonResponse([
            'status' => false,
            'message' => $this->getMessage(),
        ], $code = $this->getCode());
    }
}