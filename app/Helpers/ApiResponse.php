<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
    public static function success(mixed $data = null, string $message = 'Success', int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'status'  => $statusCode,
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $statusCode);
    }

    public static function fail(string $message = 'Failed', int $statusCode = 400, mixed $errors = null): JsonResponse
    {
        return response()->json([
            'status'  => $statusCode,
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], $statusCode);
    }

    public static function requestInvalid(array $errors = [], int $statusCode = 422): JsonResponse
    {
        return response()->json([
            'status'  => $statusCode,
            'success' => false,
            'message' => 'Dữ liệu không hợp lệ',
            'errors'  => $errors,
        ], $statusCode);
    }

    public static function permission(string $message = 'Bạn không có quyền thực hiện hành động này', int $statusCode = 403): JsonResponse
    {
        return response()->json([
            'status'  => $statusCode,
            'success' => false,
            'message' => $message,
        ], $statusCode);
    }

    public static function successWithPagination(mixed $data = null, array $meta = [], string $message = 'Success', int $statusCode = 200): JsonResponse
    {
        return response()->json([
            'status'  => $statusCode,
            'success' => true,
            'message' => $message,
            'data'    => $data,
            'meta'    => $meta,
        ], $statusCode);
    }
}
