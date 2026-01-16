<?php

namespace App\Helpers;

use App\Exceptions\WalletInactiveException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ApiExceptionHandlerHelper
{
    public static function handle(\Throwable $e, $request)
    {
        // API
        if (! $request->expectsJson()) {
            return null;
        }

        $api = new ApiResponseHelper;

        // Logging every error
        Log::error($e->getMessage(), [
            'exception' => $e,
            'url' => $request->fullUrl(),
            'method' => $request->method(),
        ]);

        // Validation errors
        if ($e instanceof ValidationException) {
            return $api->validationError($e->errors());
        }

        // Route not found
        if ($e instanceof NotFoundHttpException) {
            return $api->notFound('Endpoint not found');
        }

        // Model not found
        if ($e instanceof ModelNotFoundException) {
            return $api->notFound('Resource not found');
        }

        // Method not allowed
        if ($e instanceof MethodNotAllowedHttpException) {
            return $api->custom(405, false, 'HTTP Method not allowed');
        }

        // Authentication
        if ($e instanceof AuthenticationException) {
            return $api->unAuthorized('Unauthenticated');
        }

        // Authorization
        if ($e instanceof AuthorizationException) {
            return $api->forbidden('You do not have permission');
        }

        // Invalid argument (custom)
        if ($e instanceof \InvalidArgumentException) {
            return $api->badRequest(config('app.debug') ? $e->getMessage() : 'Invalid argument provided');
        }

        // Wallet is not active
        if ($e instanceof WalletInactiveException) {
            return $api->unAuthorized($e->getMessage());
        }

        // Default server error
        return $api->error(
            'Server Error',
            config('app.debug') ? [
                'exception' => class_basename($e),
                'message' => $e->getMessage(),
            ] : null
        );
    }
}
