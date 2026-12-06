# API authentication

The API uses Sanctum personal access tokens. Routes are prefixed with `/api/v1` and use the `response-format:default` response envelope.

## Log in

Send credentials to `POST /api/v1/login`:

```json
{
  "email": "person@example.com",
  "password": "your-password"
}
```

On success, the formatted response contains a `data.token` value and a `data.user` object. Send the token on protected requests as a bearer token:

```http
Authorization: Bearer <token>
```

Invalid credentials and inactive accounts return `401`. Invalid request fields return Laravel's validation response. Login is limited to six requests per minute.

## Current user and log out

- `GET /api/v1/user` returns the authenticated user and requires `auth:sanctum`.
- `POST /api/v1/logout` revokes the current personal access token and requires `auth:sanctum`.

The login route does not enable response passthrough, so submitted credentials and authorization headers are not echoed in responses.
