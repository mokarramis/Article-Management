<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class BaseRequest extends FormRequest {
    protected function failedValidation(Validator $validator) {
        $response = [ 
            'status'  => 'error',
            'code'    => $validator->errors()->first(),
            'message' => config('errors.messages.'.$validator->errors()->first())
        ];

        throw new HttpResponseException(response()->json($response, 422));
    }
}
