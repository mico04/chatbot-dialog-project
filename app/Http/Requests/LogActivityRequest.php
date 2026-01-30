<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ResponseTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class LogActivityRequest extends FormRequest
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
            "subject" => "required|string",
            "status" => "required|string",
            "url" => "string",
            "method" => "string",
            "ip" => "string",
            "agent" => "string",
            "employee_id" => "required|string",
        ];
    }

    public function messages(): array
    {
        return [
            "subject.required" => "Subject is required.",
            "status.required" => "Status is required.",
            "url.required" => "URL is required.",
            "method.required" => "Method is required.",
            "ip.required" => "IP address is required.",
            "agent.required" => "Agent is required.",
            "employee_id.required" => "Employee ID is required.",
        ];
    }

    public function failedValidation(Validator $validator){
        $response = $this->failedValidationResponse($validator->errors());
        throw new HttpResponseException(response()->json($response));
    }
}
