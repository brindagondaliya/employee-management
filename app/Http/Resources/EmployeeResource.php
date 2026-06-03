<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'            => $this->id,
            'full_name'     => $this->full_name,
            'employee_code' => $this->employee_code,
            'joining_date'  => $this->joining_date?->format('Y-m-d'),
            'email'         => $this->email,
            'phone'         => $this->phone,
            'address'       => $this->address,
            'is_active'     => $this->is_active,
            'is_manager'    => $this->is_manager,
            'department'    => $this->whenLoaded('department', fn () => [
                'id'   => $this->department->id,
                'name' => $this->department->name,
            ]),
            'manager' => $this->whenLoaded('manager', fn () => $this->manager ? [
                'id'   => $this->manager->id,
                'name' => $this->manager->full_name,
            ] : null),
        ];
    }
}