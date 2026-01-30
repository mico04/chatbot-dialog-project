<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ResponseTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class EmployerSectionEmailAddressRequest extends FormRequest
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
            "employer_email_address" => $this->method() === 'POST' ? "required|string|unique:employer_section_email_addresses,employer_email_address,NULL,id,deleted_at,NULL,section_code,{$this->input('section_code')}|regex:/^[^@]+@fujitsu\.com$/i" : "required|string|unique:employer_section_email_addresses,employer_email_address,{$this->route('employer_section_email_address')},id,deleted_at,NULL,section_code,{$this->input('section_code')}|regex:/^[^@]+@fujitsu\.com$/i",
            "section_code" => "required|string"
        ];
    }

    public function messages(): array
    {
        return [
            "employer_email_address.required" => "Employer Email address is required.",
            "employer_email_address.unique" => "Employer Email address is already registered.",
            "employer_email_address.regex" => "Employer Email address must be @fujitsu.com",
            "section_code.required" => "Section Code is required.",
            "section_code.string" => "Section Code must be a string.",
        ];
    }

    public function failedValidation(Validator $validator){
        $response = $this->failedValidationResponse($validator->errors());
        throw new HttpResponseException(response()->json($response));
    }
}
