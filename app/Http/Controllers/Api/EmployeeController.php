<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Resources\EmployeeResource;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $employees = Employee::query()
            ->with(['department', 'manager'])
            ->when($request->input('search'),
                fn ($q, $v) => $q->search($v))
            ->when($request->integer('department_id'),
                fn ($q, $v) => $q->byDepartment($v))
            ->when($request->integer('manager_id'),
                fn ($q, $v) => $q->byManager($v))
            ->when(
                $request->input('joining_from') || $request->input('joining_to'),
                fn ($q) => $q->byJoiningDateRange(
                    $request->input('joining_from'),
                    $request->input('joining_to')
                )
            )
            ->orderByDesc('id')
            ->paginate($request->integer('per_page', 10));

        return EmployeeResource::collection($employees);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmployeeRequest $request): JsonResponse
    {
        $employee = Employee::create($request->validated());
        $employee->load(['department', 'manager']);

        return response()->json([
            'message'  => 'Employee created successfully.',
            'employee' => new EmployeeResource($employee),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee): JsonResponse
    {
        $employee->load(['department', 'manager']);

        return response()->json([
            'employee' => new EmployeeResource($employee)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(StoreEmployeeRequest $request, Employee $employee): JsonResponse
    {
        $employee->update($request->validated());
        $employee->load(['department', 'manager']);

        return response()->json([
            'message'  => 'Employee updated successfully.',
            'employee' => new EmployeeResource($employee),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee): JsonResponse
    {
        $employee->delete();

        return response()->json([
            'message' => 'Employee deleted successfully.'
        ]);
    }

    /**
     * Auto generate next employee code.
     * ✅ Race condition fix — atomic DB lock use karyu
     */
    public function nextCode(): JsonResponse
    {
        $lock = Cache::lock('employee_code_lock', 5);

        try {
            $lock->block(5);

            $lastCode = Employee::withTrashed()
                ->orderByDesc('id')
                ->value('employee_code') ?? 'E000';

            $number  = (int) ltrim(substr($lastCode, 1), '0');
            $newCode = 'E' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);

            return response()->json(['code' => $newCode]);

        } catch (\Illuminate\Contracts\Cache\LockTimeoutException $e) {
            return response()->json([
                'message' => 'Could not generate code. Please try again.'
            ], 409);
        } finally {
            $lock->release();
        }
    }
}
