<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Traits\ResponseTrait;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class EndRobotResponseRequest extends FormRequest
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

        if($this->getPathInfo() === '/api/update-end-robot-response-tag'){
            // Update end_robot_response column
            return [
                "tag_id" => "required|numeric",
                "end_robot_response" => "required|boolean"
            ];
        } else{
            // Update for_recovery column
            return [
                "tag_id" => "required|numeric",
                "for_recovery" => "required|boolean"
            ];
        }
    }

    public function messages(): array
    {
        return [
            "tag_id.required" => "Tag ID is required.",
            "tag_id.numeric" => "Tag ID must be a number.",
            "end_robot_response.required" => "End Robot Response is required.",
            "end_robot_response.boolean" => "End Robot Response must be true or false.",
            "for_recovery.required" => "For Recovery is required.",
            "for_recovery.boolean" => "For Recovery must be true or false."
        ];
    }

    public function failedValidation(Validator $validator){
        $response = $this->failedValidationResponse($validator->errors());
        throw new HttpResponseException(response()->json($response));
    }
}
