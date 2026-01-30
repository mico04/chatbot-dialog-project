<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ResponseTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UserRequest extends FormRequest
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
        if($this->path() === 'api/users'){
            return [
                "employee_id" => $this->method() === 'POST' ? "required|string|unique:users,employee_id,NULL,employee_id,deleted_at,NULL" : "",
                "section_id" => "required|numeric",
            ];
        } else {
            return [
                "employee_id" => "required|string",
                "is_admin" => "required|boolean",
            ];
        }
    }

    public function messages(): array
    {
        return [
            "employee_id.required" => "Employee ID is required.",
            "employee_id.unique" => "Employee ID is already registered.",
            "section_id.required" => "Section is required.",
            "section_id.numeric" => "Section must be a number.",
            "is_admin.boolean" => "Admin access must be a true or false.",
            "is_admin.required" => "Admin access is required.",
        ];
    }

    public function failedValidation(Validator $validator){
        $response = $this->failedValidationResponse($validator->errors());
        throw new HttpResponseException(response()->json($response));
    }
}
