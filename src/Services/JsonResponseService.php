<?php

namespace Hyder\JsonResponse\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class JsonResponseService
{
    private const DEFAULT_HEADERS = [
        'Content-Type' => 'application/json'
    ];

    private int $httpStatusCode = Response::HTTP_OK;

    private array $headers = self::DEFAULT_HEADERS;

    /**
     * Set the status code for the response.
     */
    public function statusCode(int $statusCode): self
    {
        $this->httpStatusCode = $statusCode;
        return $this;
    }

    /**
     * Add custom headers to the response.
     */
    public function withHeader(array $headers): self
    {
        $this->headers = array_merge($this->headers, $headers);
        return $this;
    }

    /**
     * Send the given payload as-is (no envelope).
     *
     * The status code and headers set before this call apply to this response
     * only; they are reset afterwards because the facade caches the resolved
     * service instance and would otherwise leak them into the next response.
     */
    public function response(array|object $data): JsonResponse
    {
        $response = response()->json($data, $this->httpStatusCode, $this->headers);

        $this->httpStatusCode = Response::HTTP_OK;
        $this->headers = self::DEFAULT_HEADERS;

        return $response;
    }

    /**
     * Build the final JSON response.
     */
    private function buildResponse(bool $success, string|array $message, array|object|null $data = null): JsonResponse
    {
        $response = [
            'success' => $success,
            'message' => $message,
        ];

        if (!is_null($data) && (is_array($data) || is_object($data))) {
            $response['data'] = $data;
        }

        return $this->response($response);
    }


    public function success(string $message = 'Request completed successfully!'): JsonResponse
    {
        return $this->httpStatusCode !== Response::HTTP_OK
            ? $this->buildResponse(true, $message)
            : $this->statusCode(Response::HTTP_OK)->buildResponse(true, $message);
    }

    public function accepted(string $message = 'Request accepted!', array|object|null $data = null): JsonResponse
    {
        return $this->statusCode(Response::HTTP_ACCEPTED)->buildResponse(true, $message, $data);
    }

    public function created(string $message = 'Data created successfully!', array|object $data = []): JsonResponse
    {
        return $this->statusCode(Response::HTTP_CREATED)->buildResponse(true, $message, $data);
    }

    public function updated(string $message = 'Data updated successfully!', array|object $data = []): JsonResponse
    {
        return $this->statusCode(Response::HTTP_OK)->buildResponse(true, $message, $data);
    }


    public function data(array|object $data, string $message = 'Data fetched successfully!'): JsonResponse
    {
        return $this->httpStatusCode !== Response::HTTP_OK
            ? $this->buildResponse(true, $message, $data)
            : $this->statusCode(Response::HTTP_OK)->buildResponse(true, $message, $data);
    }

    public function badRequest(string $message = 'Bad request!'): JsonResponse
    {
        return $this->statusCode(Response::HTTP_BAD_REQUEST)->buildResponse(false, $message);
    }

    public function unauthenticated(string $message = 'Unauthenticated!'): JsonResponse
    {
        return $this->statusCode(Response::HTTP_UNAUTHORIZED)->buildResponse(false, $message);
    }

    public function invalidRequest(string $message = 'Invalid request!'): JsonResponse
    {
        return $this->statusCode(Response::HTTP_FORBIDDEN)->buildResponse(false, $message);
    }

    public function validationError(string $message = 'Required field is missing!'): JsonResponse
    {
        return $this->statusCode(Response::HTTP_UNPROCESSABLE_ENTITY)->buildResponse(false, $message);
    }

    public function notFound(string $message = 'Not found!'): JsonResponse
    {
        return $this->statusCode(Response::HTTP_NOT_FOUND)->buildResponse(false, $message);
    }

    public function internalError(string $message = 'Internal server error!'): JsonResponse
    {
        return $this->statusCode(Response::HTTP_INTERNAL_SERVER_ERROR)->buildResponse(false, $message);
    }

    public function error(string|array $message = 'Something went wrong!', int $statusCode = Response::HTTP_INTERNAL_SERVER_ERROR): JsonResponse
    {
        return $this->httpStatusCode !== Response::HTTP_OK
            ? $this->buildResponse(false, $message)
            : $this->statusCode($statusCode)->buildResponse(false, $message);
    }

    /**
     * Structured error response: {success:false, message, error:{code, details?}}.
     *
     * `code` is a stable machine-readable identifier clients can branch on;
     * `details` carries extra context such as per-field validation messages.
     */
    public function fail(
        string $code,
        string|array $message = 'Something went wrong!',
        int $statusCode = Response::HTTP_BAD_REQUEST,
        ?array $details = null
    ): JsonResponse {
        $error = ['code' => $code];

        if (!is_null($details)) {
            $error['details'] = $details;
        }

        return $this->statusCode($statusCode)->response([
            'success' => false,
            'message' => $message,
            'error' => $error,
        ]);
    }
}
