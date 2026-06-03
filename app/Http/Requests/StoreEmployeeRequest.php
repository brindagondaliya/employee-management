<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')?->id;

        return [
            'full_name'     => ['required', 'string', 'max:255'],
            'employee_code' => [
                'required', 'string', 'max:20',
                Rule::unique('employees', 'employee_code')
                    ->ignore($employeeId)
                    ->whereNull('deleted_at'),
            ],
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'manager_id'    => [
                'nullable', 'integer',
                Rule::exists('employees', 'id')->where('is_manager', true), // ← only managers
            ],
            'joining_date'  => ['required', 'date', 'before_or_equal:today'],
            'email'         => [
                'nullable', 'email',
                Rule::unique('employees', 'email')
                    ->ignore($employeeId)
                    ->whereNull('deleted_at'),
            ],
            'phone'      => ['nullable', 'string', 'max:20'],
            'address'    => ['nullable', 'string', 'max:500'],
            'is_manager' => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required'           => 'Full name is required.',
            'employee_code.required'       => 'Employee code is required.',
            'employee_code.unique'         => 'This employee code is already taken.',
            'department_id.required'       => 'Please select a department.',
            'manager_id.exists'            => 'Selected manager does not exist.',
            'joining_date.required'        => 'Joining date is required.',
            'joining_date.before_or_equal' => 'Joining date cannot be a future date.',
            'email.unique'                 => 'This email is already registered.',
        ];
    }
}