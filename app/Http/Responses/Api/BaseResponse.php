<?php

namespace App\Http\Responses\Api;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class BaseResponse
{

    public static function gridData($data = [], $status = 200, $message = '', $meta = [], $errors = [], $alias = ''): JsonResponse
    {
        $data = [
            'data' => $data,
            'meta' => $meta,
            'result' => [
                'status' => $status,
                'message' => $message ?: self::getAlias($status),
                'alias' => $alias ?: self::getAlias($status),
            ],
        ];
        if (!empty($errors)) {
            $data = array_merge($data, ['errors' => $errors]);
        }
        return response()->json($data, $status);
    }

    public static function successData($data = [], $status = 200, $message = '', $alias = ''): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'result' => [
                'status' => $status,
                'message' => $message ?: self::getAlias($status),
                'alias' => $alias ?: self::getAlias($status),
            ],
        ], $status);
    }

    public static function errorData($status = 200, $message = '', $data = [], $alias = ''): JsonResponse
    {
        return response()->json([
            'data' => $data,
            'result' => [
                'status' => $status,
                'message' => $message ?: self::getAlias($status),
                'alias' => $alias ?: self::getAlias($status),
            ],
        ], $status);
    }

    public static function exceptionData(\Throwable $exception, array $data = [], ?int $statusCode = null): JsonResponse
    {
        if ($statusCode) {
            $status = $statusCode;
        } else {
            $status = is_string($code = $exception->getCode()) || $code == 0 ? 500 : $code;
        }

        return response()->json([
            'data' => $data,
            'result' => [
                'status' => $status,
                'message' => $exception->getMessage(),
                'alias' => property_exists($exception,'alias') ? $exception->alias : self::getAlias($status),
            ],
        ], $status);
    }

    public static function getAlias($status): string
    {
        return match ($status) {
            ResponseAlias::HTTP_OK => 'success',
            ResponseAlias::HTTP_INTERNAL_SERVER_ERROR => 'internal_server_error',
            ResponseAlias::HTTP_NOT_FOUND => 'not_found',
            ResponseAlias::HTTP_UNAUTHORIZED => 'unauthorized',
            ResponseAlias::HTTP_FORBIDDEN => 'forbidden',
            ResponseAlias::HTTP_BAD_REQUEST => 'bad_request',
            ResponseAlias::HTTP_CREATED => 'created',
            ResponseAlias::HTTP_METHOD_NOT_ALLOWED => 'method_not_allowed',
            ResponseAlias::HTTP_TOO_MANY_REQUESTS => 'too_many_requests',
            default => '',
        };
    }
}
