<?php

namespace App\Traits;

trait Response
{
  public function baseResponse($data, $message, $status)
  {
    return response()->json([
      'data'    => $data,
      'message' => $message
    ], $status);
  }

  public function SuccessResponse($data, $message, $status=200){
    return $this->baseResponse($data, $message, $status);
  }

  public function ErrorResponse($data, $message, $status=500) {
    return $this->baseResponse($data, $message, $status);
  }

}