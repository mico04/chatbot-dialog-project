<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ResponseTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UserInputEmailSendRequest extends FormRequest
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
            "tag_id" => $this->method() === 'POST' ? "required|numeric" : "",
            "email_address_id" => "required|numeric",
            "required_input_label" => "required|string",
        ];
    }

    public function messages(): array
    {
        return [
            "tag_id.required" => "Tag ID is required.",
            "tag_id.numeric" => "Tag ID must be a number.",
            "email_address_id.required" => "Email address ID is required.",
            "email_address_id.numeric" => "Email address ID must be a number.",
            "required_input_label.required" => "Required input label is required.",
            "required_input_label.string" => "Required input label must be a string.",
        ];
    }

    public function failedValidation(Validator $validator){
        $response = $this->failedValidationResponse($validator->errors());
        throw new HttpResponseException(response()->json($response));
    }
}
