<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JournalApiRequest extends FormRequest
{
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
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'endpoint' => [
                'required',
                'string',
                'max:255',
            ],
            'query_parameter' => [
                'required',
                'string',
                'max:255',
            ],
            'status' => [
                'required',
                'string',
                Rule::in(['active', 'inactive']),
            ],
            'description' => [
                'nullable',
                'string',
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'กรุณาระบุชื่อของ api',
            'name.string' => 'ชื่อต้องเป็นตัวอักษร',
            'name.max' => 'ชื่อต้องไม่เกิน 255 ตัวอักษร',
            'endpoint.required' => 'กรุณาระบุ endpoint ของ api',
            'endpoint.string' => 'endpoint ต้องเป็นตัวอักษร',
            'endpoint.max' => 'endpoint ต้องไม่เกิน 255 ตัวอักษร',
            'query_parameter.required' => 'กรุณาระบุ query parameter ของ api',
            'query_parameter.string' => 'query parameter ต้องเป็นตัวอักษร',
            'query_parameter.max' => 'query parameter ต้องไม่เกิน 255 ตัวอักษร',
            'status.required' => 'กรุณาระบุ status ของ api',
            'status.in' => 'status ต้องเป็น active หรือ inactive เท่านั้น',
        ];
    }
}
