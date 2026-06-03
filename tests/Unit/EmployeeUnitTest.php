<?php

namespace Tests\Unit;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeUnitTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function employee_belongs_to_department(): void
    {
        $department = Department::create(['name' => 'IT']);

        $employee = Employee::create([
            'full_name'     => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $department->id,
            'joining_date'  => '2020-01-01',
        ]);

        $this->assertInstanceOf(Department::class, $employee->department);
        $this->assertEquals('IT', $employee->department->name);
    }

    /** @test */
    public function employee_belongs_to_manager_who_is_also_employee(): void
    {
        $department = Department::create(['name' => 'IT']);

        // Manager is an employee!
        $manager = Employee::create([
            'full_name'     => 'Test Manager',
            'employee_code' => 'M001',
            'department_id' => $department->id,
            'joining_date'  => '2015-01-01',
            'is_manager'    => true,
        ]);

        $employee = Employee::create([
            'full_name'     => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $department->id,
            'manager_id'    => $manager->id,
            'joining_date'  => '2020-01-01',
        ]);

        // Both are Employee instances!
        $this->assertInstanceOf(Employee::class, $employee->manager);
        $this->assertEquals('Test Manager', $employee->manager->full_name);
        $this->assertTrue($employee->manager->is_manager);
    }

    /** @test */
    public function manager_can_have_subordinates(): void
    {
        $department = Department::create(['name' => 'IT']);

        $manager = Employee::create([
            'full_name'     => 'Test Manager',
            'employee_code' => 'M001',
            'department_id' => $department->id,
            'joining_date'  => '2015-01-01',
            'is_manager'    => true,
        ]);

        Employee::create([
            'full_name'     => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $department->id,
            'manager_id'    => $manager->id,
            'joining_date'  => '2020-01-01',
        ]);

        Employee::create([
            'full_name'     => 'Jane Doe',
            'employee_code' => 'E002',
            'department_id' => $department->id,
            'manager_id'    => $manager->id,
            'joining_date'  => '2021-01-01',
        ]);

        $this->assertCount(2, $manager->subordinates);
    }

    /** @test */
    public function employee_soft_deletes(): void
    {
        $department = Department::create(['name' => 'IT']);

        $employee = Employee::create([
            'full_name'     => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $department->id,
            'joining_date'  => '2020-01-01',
        ]);

        $employee->delete();

        $this->assertSoftDeleted('employees', ['id' => $employee->id]);
        $this->assertNull(Employee::find($employee->id));
        $this->assertNotNull(Employee::withTrashed()->find($employee->id));
    }

    /** @test */
    public function employee_search_scope_works(): void
    {
        $department = Department::create(['name' => 'IT']);

        Employee::create([
            'full_name'     => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $department->id,
            'joining_date'  => '2020-01-01',
        ]);

        Employee::create([
            'full_name'     => 'Jane Doe',
            'employee_code' => 'E002',
            'department_id' => $department->id,
            'joining_date'  => '2020-01-01',
        ]);

        $results = Employee::search('John')->get();

        $this->assertCount(1, $results);
        $this->assertEquals('John Smith', $results->first()->full_name);
    }

    /** @test */
    public function managers_scope_returns_only_managers(): void
    {
        $department = Department::create(['name' => 'IT']);

        Employee::create([
            'full_name'     => 'Manager One',
            'employee_code' => 'M001',
            'department_id' => $department->id,
            'joining_date'  => '2015-01-01',
            'is_manager'    => true,
        ]);

        Employee::create([
            'full_name'     => 'Regular Employee',
            'employee_code' => 'E001',
            'department_id' => $department->id,
            'joining_date'  => '2020-01-01',
            'is_manager'    => false,
        ]);

        $managers = Employee::managers()->get();

        $this->assertCount(1, $managers);
        $this->assertEquals('Manager One', $managers->first()->full_name);
    }
}