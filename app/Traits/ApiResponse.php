<?php

namespace App\Traits;

trait ApiResponse
{
    /**
     * Base response format
     */
    private function respond(
        int $code,
        bool $success,
        string $message,
        $data = null,
        $meta = null,
        $errors = null
    ) {
        $response = [
            'success' => $success,
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ];

        if ($meta !== null) {
            $response['meta'] = $meta;
        }

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    /**
     * 200 OK
     */
    public function success(string $message = 'Success', $data = null, $meta = null)
    {
        return $this->respond(200, true, $message, $data, $meta);
    }

    /**
     * 201 Created
     */
    public function created(string $message = 'Created', $data = null, $meta = null)
    {
        return $this->respond(201, true, $message, $data, $meta);
    }

    /**
     * 400 Bad Request
     */
    public function badRequest(string $message = 'Bad Request', $errors = null)
    {
        return $this->respond(400, false, $message, null, null, $errors);
    }

    /**
     * 401 Unauthorized
     */
    public function unAuthorized(string $message = 'Unauthorized', $errors = null)
    {
        return $this->respond(401, false, $message, null, null, $errors);
    }

    /**
     * 403 Forbidden
     */
    public function forbidden(string $message = 'Forbidden', $errors = null)
    {
        return $this->respond(403, false, $message, null, null, $errors);
    }

    /**
     * 404 Not Found
     */
    public function notFound(string $message = 'Not Found', $errors = null)
    {
        return $this->respond(404, false, $message, null, null, $errors);
    }

    /**
     * 422 Validation Error
     */
    public function validationError(array $errors = [], string $message = 'Validation Error')
    {
        return $this->respond(422, false, $message, null, null, $errors);
    }

    /**
     * 500 Server Error
     */
    public function error(string $message = 'Server Error', $errors = null)
    {
        return $this->respond(500, false, $message, null, null, $errors);
    }

    /**
     * Custom Response
     */
    public function custom(int $code, bool $success, string $message, $data = null, $meta = null, $errors = null)
    {
        return $this->respond($code, $success, $message, $data, $meta, $errors);
    }
}
