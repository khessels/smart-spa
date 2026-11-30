# Using `response-format` middleware

`khessels/response-format` is a Laravel middleware package that normalizes supported API responses. It is not part of Laravel itself. When enabled on a route, it wraps response data with the content type and HTTP status. The `passthrough` option also echoes request data and headers in the response.

## Install and register

This project uses the package from its VCS repository:

```json
{
    "repositories": {
        "response-format": {
            "type": "vcs",
            "url": "https://github.com/khessels/response-format.git"
        }
    },
    "require": {
        "khessels/response-format": "dev-master"
    }
}
```

Check the package's current compatibility before using that constraint: the installed package requires `illuminate/support` `^13.0`. Laravel package discovery registers its service provider and the `response-format` middleware alias. If package discovery is disabled, register `khessels\responseformat\Providers\ResponseFormatServiceProvider` manually.

## Apply it to API routes

Laravel automatically gives routes in `routes/api.php` the `/api` prefix. Add the middleware to an individual route to opt in:

```php
Route::get('profile', [UserController::class, 'profile'])
    ->middleware('response-format');
```

`response-format` uses the `default` format and does not include request passthrough by default. You can state the defaults explicitly or enable passthrough:

```php
Route::post('items', [ItemController::class, 'store'])
    ->middleware('response-format:default,passthrough');
```

You can apply middleware to a group when every route in that group should use it:

```php
Route::middleware('response-format:default')->group(function () {
    Route::get('profile', [UserController::class, 'profile']);
    Route::post('items', [ItemController::class, 'store']);
});
```

### Applying it to the routes in this project

In the current `routes/api.php`:

- The `GET lcsc/retrieve/article/{articleId?}` route is inside the `auth:sanctum` and `role:admin` groups. To format its response, chain middleware onto the route:

  ```php
  Route::get('article/{articleId?}', [\App\Http\Controllers\LCSCController::class, 'retrieveArticle'])
      ->middleware('response-format:default,passthrough');
  ```

  The middleware comment on that route can be replaced with this chain. Omit `,passthrough` if the response should not echo request details.
- The `DELETE /tag/{id}`, `PATCH /tag`, and `POST /tag` routes already use `response-format:default,passthrough`. They do not need another middleware declaration.
- The `/login`, `/user`, and `/logout` routes do not currently use the formatter. Add it to each route (or to a group containing only the routes you want formatted) if clients of those endpoints need the envelope.

The route strings above omit `/api`, since Laravel applies that prefix to this file automatically. Middleware groups can be nested with the existing authentication and role groups; keep the formatter scoped to the endpoints whose response contract you intend to change.

## Response envelope

The middleware leaves the actual HTTP status code in place and adds it to the response body as `status`. For a successful JSON response such as:

```php
return response()->json([
    'id' => 42,
    'message' => 'Saved',
    'success' => true,
], 201);
```

the formatted body is shaped like:

```json
{
    "data": {
        "id": 42
    },
    "data-type": "application/json",
    "status": 201,
    "message": "Saved",
    "success": true
}
```

For JSON responses, `message` and `success` are promoted to top-level fields when present; the other response fields remain under `data`. For 4xx JSON responses, `error_message` and `error_code` are promoted when present. Text and HTML bodies are placed in `data`. The `data-type` field contains the response content type without its charset or other parameters.

The middleware handles successful responses (2xx and 3xx), client errors (4xx), and server errors (5xx) differently. For 5xx responses, it returns a generic `error_message` of `Server error` with the status; do not rely on the original server-error body being preserved. Responses with other content types are passed through unchanged. Controller actions should return a Laravel response with a supported content type (typically `response()->json(...)`) when they need the envelope.

## Options and request headers

| Setting | Default | Effect |
| --- | --- | --- |
| Format | `default` | Wraps supported responses. |
| Passthrough | Off | Adds the request body/data and request headers under `passthrough`. |

You can override the format for one request:

```http
X-Response-Format: none
```

The package README documents `none` as bypassing formatting and `default` as enabling it. However, the installed middleware reads the header collection as arrays and matches the format as a scalar; in this version, `X-Response-Format: none` may therefore fail to bypass formatting. Verify this override with your installed version before relying on it. To reliably bypass formatting for a route, use `->middleware('response-format:none')`.

To turn passthrough on for one request, send:

```http
X-Response-Passthrough: true
```

Passthrough includes request headers as well as request data. Avoid enabling it for requests containing credentials, tokens, or other sensitive values. A route configured with passthrough already on should not be used where clients must be able to suppress that echo.

The tag routes in this project's `routes/api.php` already enable passthrough. Review whether returning all request headers—including possible authorization credentials—is appropriate for those endpoints before exposing them to clients.

## Practical guidance

- Treat adding this middleware as an API contract change: clients will receive an envelope instead of the controller's original top-level response.
- Apply it consistently to an API group only when all endpoints in that group should return the same envelope.
- Use `passthrough` only when an asynchronous client needs the submitted request echoed back.
- Test successful, validation/error, and server-error responses before enabling the middleware on existing endpoints.
- Use Laravel's regular response behavior on routes whose clients depend on the unmodified response body.
