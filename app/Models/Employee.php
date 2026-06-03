<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Table('employees')]
#[Fillable(['full_name', 'employee_code', 'department_id', 'manager_id', 'joining_date', 'email', 'phone', 'address', 'is_active', 'is_manager'])]
class Employee extends Model
{
    use HasFactory, SoftDeletes;

    protected $casts = [
        'joining_date' => 'date',
        'is_active'    => 'boolean',
        'is_manager'   => 'boolean',
    ];

    // Employee belongs to a department
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    // Employee belongs to a manager (self-reference)
    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    // Manager has many subordinates (self-reference)
    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'manager_id');
    }

    // Scope: only managers
    public function scopeManagers($query)
    {
        return $query->where('is_manager', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('full_name', 'LIKE', "%{$search}%");
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeByManager($query, $managerId)
    {
        return $query->where('manager_id', $managerId);
    }

    public function scopeByJoiningDateRange($query, $from, $to)
    {
        if ($from) $query->whereDate('joining_date', '>=', $from);
        if ($to)   $query->whereDate('joining_date', '<=', $to);
        return $query;
    }
}