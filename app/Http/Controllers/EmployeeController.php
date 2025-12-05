<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController; // FIX Laravel 12
use App\Models\Employee;

class EmployeeController extends BaseController
{
    public function __construct()
    {
        // Hanya bisa diakses user login
        // Kalau belum punya auth, hapus saja baris ini
        // $this->middleware('auth');
    }

    public function index()
    {
        $employees = Employee::orderBy('name')->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Employee::create($request->only('name', 'specialty', 'phone'));

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee added.');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $employee->update($request->only('name', 'specialty', 'phone'));

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();

        return back()->with('success', 'Employee removed.');
    }
}
