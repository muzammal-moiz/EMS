<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class EmployeeController extends Controller
{
    public function __construct()
    {
    
    }

    public function index(Request $request)
    {
        $user = $request->user();
        
        if ($user->hasRole('admin')) {
            $employees = Employee::with('department')->get();
        } elseif ($user->hasRole('manager')) {
            $employees = Employee::whereHas('department', function ($query) use ($user) {
                $query->where('id', $user->employee->department_id);
            })->with('department')->get();
        } else {
            $employees = Employee::where('id', $user->employee->id)->with('department')->get();
        }

        return response()->json($employees);
    }

    public function store(Request $request)
    {
        // $this->authorize('create', Employee::class);
        
        $employee = Employee::create($request->all());
        return response()->json($employee, 201);
    }

    public function show(Employee $employee)
    {
        $this->authorize('view', $employee);
        return response()->json($employee->load('department'));
    }

    public function update(Request $request, Employee $employee)
    {
        $this->authorize('update', $employee);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'required|string|max:20',
            'department_id' => 'required|exists:departments,id',
            'joining_date' => 'required|date'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $employee->update($request->all());
        return response()->json($employee);
    }

    public function destroy(Employee $employee)
    {
        $this->authorize('delete', $employee);
        $employee->delete();
        return response()->json(null, 204);
    }
} 