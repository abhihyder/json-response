<?php

namespace Hyder\JsonResponse\Facades;

use Illuminate\Support\Facades\Facade;


/**
 * @method static \Hyder\JsonResponse\Services\JsonResponseService success(string $message = "Request completed successfully!")
 * @method static \Hyder\JsonResponse\Services\JsonResponseService created(string $message = "Data created successfully!", array $data = [])
 * @method static \Hyder\JsonResponse\Services\JsonResponseService updated(string $message = "Data updated successfully!", array $data = [])
 * @method static \Hyder\JsonResponse\Services\JsonResponseService withData(array|object $data, string $message = "Data fetched successfully!")
 * @method static \Hyder\JsonResponse\Services\JsonResponseService badRequest(string $message = "Bad request!")
 * @method static \Hyder\JsonResponse\Services\JsonResponseService unauthenticated(string $message = 'Unauthenticated!')
 * @method static \Hyder\JsonResponse\Services\JsonResponseService invalidRequest(string $message = 'Invalid request!')
 * @method static \Hyder\JsonResponse\Services\JsonResponseService validationError(string $message = 'Required field is missing!')
 * @method static \Hyder\JsonResponse\Services\JsonResponseService notFound(string $message = 'Not found!')
 * @method static \Hyder\JsonResponse\Services\JsonResponseService internalError(string $message = 'Internal server error!')
 * @method static \Hyder\JsonResponse\Services\JsonResponseService error(string|array $message = 'Something went wrong!', int $statusCode = 500)
 * @method static \Hyder\JsonResponse\Services\JsonResponseService statusCode(int $statusCode)
 * @method static \Hyder\JsonResponse\Services\JsonResponseService withHeader(array $header)
 */


class JsonResponse extends Facade
{
    public static function getFacadeAccessor()
    {
        return 'json-response-service';
    }
}
