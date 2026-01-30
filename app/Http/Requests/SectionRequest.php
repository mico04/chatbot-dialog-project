<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ResponseTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class SectionRequest extends FormRequest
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
            "section_name" => $this->method() === 'POST' ? "required|string|unique:sections,section_name,NULL,id,deleted_at,NULL" : "required|string|unique:sections,section_name,{$this->route('section')},id,deleted_at,NULL",
            "section_code" => $this->method() === 'POST' ? "required|string|unique:sections,section_code,NULL,id,deleted_at,NULL" : "required|string|unique:sections,section_code,{$this->route('section')},id,deleted_at,NULL"

        ];
    }

    public function messages(): array
    {
        return [
            "section_name.required" => "Section Name is required.",
            "section_code.required" => "Section Code is required.",
            "section_code.unique" => "Section Code already registered.",
            "section_name.unique" => "Section Name already registered.",
        ];
    }

    public function failedValidation(Validator $validator){
        $response = $this->failedValidationResponse($validator->errors());
        throw new HttpResponseException(response()->json($response));
    }
}
