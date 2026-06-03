<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $managers = Employee::managers()
            ->active()
            ->when(
                $request->integer('department_id'),
                fn ($q, $id) => $q->where('department_id', $id)
            )
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'department_id']);

        return response()->json(['managers' => $managers]);
    }
}