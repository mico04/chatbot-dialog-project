<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ResponseTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class DialogRequest extends FormRequest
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
            "user_input_id" => "numeric",
            "robot_response_id" => "numeric",
            "parent_dialog_id" => "numeric",
            "section_id" => "numeric"
        ];
    }

    public function messages(): array
    {
        return [
            "user_input_id.numeric" => "User input ID must be a number.",
            "robot_response_id.numeric" => "Robot Response must be a number.",
            "parent_dialog_id.numeric" => "Parent dialog ID must be a number.",
            "section_id.numeric" => "Section ID must be a number.",
        ];
    }

    public function failedValidation(Validator $validator){
        $response = $this->failedValidationResponse($validator->errors());
        throw new HttpResponseException(response()->json($response));
    }
}
