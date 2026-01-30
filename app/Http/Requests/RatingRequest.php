<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ResponseTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class RatingRequest extends FormRequest
{
    use ResponseTrait;
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "tag_id" => "required|numeric",
            "rate" => "required|decimal:1|min:1|max:5"
        ];
    }

    public function messages(): array
    {
        return [
            "tag_id.required" => "Tag ID is required.",
            "tag_id.numeric" => "Tag ID must be a number.",
            "rate.required" => "Rate is required.",
            "rate.decimal" => "Rate must have 1 decimal place.",
            "rate.min" => "Rate must be at least 1.",
            "rate.max" => "Rate must be at most 5."
        ];
    }

    public function failedValidation(Validator $validator){
        $response = $this->failedValidationResponse($validator->errors());
        throw new HttpResponseException(response()->json($response));
    }
}
