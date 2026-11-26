# Changelog

## [3.1.0]
### Added
- `fail(string $code, string|array $message, int $statusCode = 400, ?array $details = null)` returns the structured error envelope `{success:false, message, error:{code, details?}}`.
- `accepted(string $message, array|object|null $data = null)` returns a 202 response.
- `response()` documented on the facade; `statusCode()`/`withHeader()` now correctly typed as returning the service (chainable).

### Fixed
- Status code and headers no longer leak between responses: `response()` resets them after building the response (the facade caches the resolved service instance).

## [3.0.0] - 2025-05-18
### Breaking Changes
- Removed the `withData()` method. Use the new `data()` method instead.
- Changed the JSON response key from `status` to `success` to improve clarity.
- Renamed internal property from `statusCode` to `httpStatusCode` to avoid naming conflicts.
- Method `statusCode()` now works with the new `httpStatusCode` property.

### Added
- Added the `data()` method for returning data responses with success status and message.

### Removed
- Completely removed the `withData()` method without deprecation.

### Notes
- Update all usages of `withData()` to use `data()` method.
- Update your code or clients expecting a `status` key in JSON response to expect `success` instead.
