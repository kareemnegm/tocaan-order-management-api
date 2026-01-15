<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of exception types with their corresponding custom log levels.
     *
     * @var array<class-string<\Throwable>, \Psr\Log\LogLevel::*>
     */
    protected $levels = [
        //
    ];

    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<\Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (ValidationException $e, $request) {
            if (!$request->expectsJson()) {
                return null;
            }

            $errors = $e->errors();
            // Extract message from errors if it exists (from throwValidationException)
            $message = $errors['message'][0] ?? __('errors.common.validation_failed');

            return response()->json([
                'success' => false,
                'message' => $message,
                'errors' => $errors,
            ], 422);
        });

        $this->renderable(function (AuthenticationException $e, $request) {
            if (!$request->expectsJson()) {
                return null;
            }

            // Use exception message if it's a translation key, otherwise use default
            $message = $e->getMessage();
            if (str_contains($message, '.')) {
                $translated = __($message);
                if ($translated !== $message) {
                    $message = $translated;
                }
            }

            return response()->json([
                'success' => false,
                'message' => $message ?: __('errors.common.unauthenticated'),
            ], 401);
        });

        $this->renderable(function (ModelNotFoundException $e, $request) {
            if (!$request->expectsJson()) {
                return null;
            }

            // Use exception message if it's a translation key, otherwise use default
            $message = $e->getMessage();
            if (str_contains($message, '.')) {
                $translated = __($message);
                if ($translated !== $message) {
                    $message = $translated;
                }
            }

            return response()->json([
                'success' => false,
                'message' => $message ?: __('errors.common.resource_not_found'),
            ], 404);
        });
    }
}
