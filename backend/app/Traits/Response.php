<?php

namespace App\Traits;

trait Response
{
    protected function created($message = "Created successfully.", $data = [])
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], 201);
    }
    protected function updated($message = "Updated successfully.", $data = [])
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], 200);
    }
    protected function deleted($message = "Deleted successfully.")
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
        ], 204);
    }
    protected function customResponse($message = "", $status = 200, $data = [])
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data,
        ], $status);
    }

    protected function failed($message = "", $status = 404)
    {
        return response()->json([
            'status' => 'Failed',
            'message' => $message,
        ], $status);
    }
    protected function success($message = "", $status = 200)
    {
        return response()->json([
            'status' => 'Success',
            'message' => $message,
        ], $status);
    }

}
