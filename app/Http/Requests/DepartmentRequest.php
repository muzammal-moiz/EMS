<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DepartmentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:departments',
            'description' => 'nullable|string'
        ];

        // If updating, modify the unique rule for code
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['code'] = 'required|string|max:50|unique:departments,code,' . $this->department->id;
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Department name is required',
            'name.max' => 'Department name cannot exceed 255 characters',
            'code.required' => 'Department code is required',
            'code.max' => 'Department code cannot exceed 50 characters',
            'code.unique' => 'This department code is already in use',
        ];
    }
} 