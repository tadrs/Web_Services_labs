<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Response;

abstract class Controller
{
    public function success($data, $message = '', $status = 200) {
        return Response::json([
            'success' => true,
            'message' => $message,
            'data'    => $data
        ], $status);
    }

    public function error($errors, $message = '', $status = 400) {
        return Response::json([
            'success' => false,
            'message' => $message,
            'errors'  => $errors
        ], $status);
    }
}