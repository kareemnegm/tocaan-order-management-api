<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

trait ResponseApiTrait
{
    /**
     * Throw validation exception.
     * Used for business logic errors that should return 422 status.
     *
     * @param string $message Translation key or message
     * @param string $key
     * @throws ValidationException
     */
    public function throwValidationException(string $message, string $key = 'message'): void
    {
        throw ValidationException::withMessages([$key => $message]);
    }

    /**
     * Show success/error message response.
     *
     * @param string $message Translation key or message
     * @param int $status HTTP status code
     * @param string $key Response key
     * @return JsonResponse
     */
    public function showMessage(string $message, int $status = 200, string $key = 'message'): JsonResponse
    {
        return response()->json([
            'success' => $status >= 200 && $status < 300,
            $key => $message,
        ], $status);
    }

    /**
     * Response with data.
     *
     * @param mixed $data
     * @param string|null $message
     * @param int $status
     * @return JsonResponse
     */
    public function responseData($data = null, ?string $message = null, int $status = 200): JsonResponse
    {
        $response = [
            'success' => $status >= 200 && $status < 300,
        ];

        if ($message) {
            $response['message'] = $message;
        }

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $status);
    }
}
