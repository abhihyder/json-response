<?php

namespace Hyder\JsonResponse\Facades;

use Illuminate\Support\Facades\Facade;


/**
 * @method static \Illuminate\Http\JsonResponse success(string $message = "Request completed successfully!")
 * @method static \Illuminate\Http\JsonResponse accepted(string $message = "Request accepted!", array|object|null $data = null)
 * @method static \Illuminate\Http\JsonResponse created(string $message = "Data created successfully!", array|object $data = [])
 * @method static \Illuminate\Http\JsonResponse updated(string $message = "Data updated successfully!", array|object $data = [])
 * @method static \Illuminate\Http\JsonResponse data(array|object $data, string $message = "Data fetched successfully!")
 * @method static \Illuminate\Http\JsonResponse badRequest(string $message = "Bad request!")
 * @method static \Illuminate\Http\JsonResponse unauthenticated(string $message = 'Unauthenticated!')
 * @method static \Illuminate\Http\JsonResponse invalidRequest(string $message = 'Invalid request!')
 * @method static \Illuminate\Http\JsonResponse validationError(string $message = 'Required field is missing!')
 * @method static \Illuminate\Http\JsonResponse notFound(string $message = 'Not found!')
 * @method static \Illuminate\Http\JsonResponse internalError(string $message = 'Internal server error!')
 * @method static \Illuminate\Http\JsonResponse error(string|array $message = 'Something went wrong!', int $statusCode = 500)
 * @method static \Illuminate\Http\JsonResponse fail(string $code, string|array $message = 'Something went wrong!', int $statusCode = 400, ?array $details = null)
 * @method static \Illuminate\Http\JsonResponse response(array|object $data)
 * @method static \Hyder\JsonResponse\Services\JsonResponseService statusCode(int $statusCode)
 * @method static \Hyder\JsonResponse\Services\JsonResponseService withHeader(array $headers)
 */


class JsonResponse extends Facade
{
    public static function getFacadeAccessor()
    {
        return 'json-response-service';
    }
}
