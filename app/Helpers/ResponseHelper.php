<?php

namespace App\Helpers;

class ResponseHelper
{
    public function success(mixed $data = [], string $message = "Success", int $status = 200)
    {
        return response()->json([
            "success" => true,
            "message" => $message,
            "data" => $data,
        ], $status);
    }

    public function error(string $message = "Error", array $errors = [], int $status = 400)
    {
        return response()->json([
            "success" => false,
            "message" => $message,
            "errors" => $errors,
        ], $status);
    }
}
