<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ResponseTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class EmailAddressRequest extends FormRequest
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
            "employer_section_email_address_id" => $this->method() === 'POST' ? "required|numeric|unique:email_addresses,employer_section_email_address_id,NULL,id,deleted_at,NULL,section_id,{$this->input('section_id')}" : "required|numeric|unique:email_addresses,employer_section_email_address_id,{$this->route('email_address')},id,deleted_at,NULL,section_id,{$this->input('section_id')}",
            "section_id" => "required|numeric"
        ];
    }

    public function messages(): array
    {
        return [
            "employer_section_email_address_id.required" => "Employer section email address ID is required.",
            "employer_section_email_address_id.numeric" => "Employer section email address ID must be a number.",
            "employer_section_email_address_id.unique" => "Email address is already registered.",
            "section_id.required" => "Section ID is required.",
            "section_id.numeric" => "Section ID must be a number.",
        ];
    }

    public function failedValidation(Validator $validator){
        $response = $this->failedValidationResponse($validator->errors());
        throw new HttpResponseException(response()->json($response));
    }
}
