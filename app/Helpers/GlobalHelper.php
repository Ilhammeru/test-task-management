<?php

use Illuminate\Support\Facades\App;

if (!function_exists('generateResponse')) {
    /**
     * Define a standardized response array.
     *
     * @param boolean $success
     * @param string $message
     * @param array $data
     * @return array
     */
    function generateResponse(bool $success, string $message, array $data = []): array
    {
        return [
            'success' => $success,
            'message' => $message,
            'data' => $data,
        ];
    }
}

if (!function_exists('apiResponse')) {
    /**
     * Define a standardized API JSON response.
     *
     * @param boolean $success
     * @param string $message
     * @param array $data
     * @param integer $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    function apiResponse(array $data = [], int $statusCode = 200): \Illuminate\Http\JsonResponse
    {
        return response()->json($data, $statusCode);
    }
}

if (!function_exists('formatThrowableMessage')) {
    function formatThrowableMessage(\Throwable $th): string
    {
        if (App::environment('local') || App::environment('development') || App::environment('staging')) {
            return sprintf(
                'Error: %s in %s on line %d',
                $th->getMessage(),
                $th->getFile(),
                $th->getLine()
            );
        } else {
            return 'An unexpected error occurred. Please try again later.';
        }
    }
}