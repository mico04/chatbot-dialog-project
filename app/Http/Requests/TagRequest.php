<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ResponseTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class TagRequest extends FormRequest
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
        if($this->getPathInfo() === '/api/tags' && $this->method() === "POST"){
            return [
                // 'tag' => "required|string|unique:tags,tag,NULL,id,deleted_at,NULL|regex:/^[A-Za-z0-9 ]+$/",
                'section_id' => "required|numeric",
                'pattern' => "required|string",
                'context_filter' => "string",
                // 'section_code' => "required|string",
                'response' => "required|string",
                'created_by' =>  "required|string",
            ];
        } else{
            $validation = [
                'tag_id' => "required|numeric",
                'created_by' =>  "required|string",
            ];
            if($this->getPathInfo() === '/api/update-response'){
                $validation['response'] = "required|string";
            }else{
                $validation['pattern'] = "required|string";
            }
            return $validation;
        }
    }

    public function messages(): array
    {
        return [
            'pattern.required' => 'Pattern is required.',
            'pattern.string' => 'Pattern must be a string/text.',
            'response.required' => 'Response is required.',
            'response.string' => 'Response must be a string/text.',
            'context_filter.string' => 'Context filter must be a string/text.',
            'tag_id.required' => 'Tag ID is required.',
            'tag_id.numeric' => 'Tag ID must be a number.',
            'created_by.required' => 'Created by is required.',
            'created_by.string' => 'Created by must be a string/text.',
            'section_id.required' => 'Section ID is required.',
            'section_id.numeric' => 'Section ID must be a number.',
        ];
    }

    public function failedValidation(Validator $validator){
        $response = $this->failedValidationResponse($validator->errors());
        throw new HttpResponseException(response()->json($response));
    }
}
