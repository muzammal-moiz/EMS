<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees',
            'phone' => 'required|string|max:20',
            'department_id' => 'required|exists:departments,id',
            'joining_date' => 'required|date'
        ];

        // If updating, modify the unique rule for email
        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['email'] = 'required|email|unique:employees,email,' . $this->employee->id;
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'Employee name is required',
            'name.max' => 'Employee name cannot exceed 255 characters',
            'email.required' => 'Email is required',
            'email.email' => 'Please enter a valid email address',
            'email.unique' => 'This email is already registered',
            'phone.required' => 'Phone number is required',
            'phone.max' => 'Phone number cannot exceed 20 characters',
            'department_id.required' => 'Department is required',
            'department_id.exists' => 'Selected department does not exist',
            'joining_date.required' => 'Joining date is required',
            'joining_date.date' => 'Please enter a valid date',
        ];
    }
} 