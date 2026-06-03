<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeTest extends TestCase
{
    use RefreshDatabase;

    protected Department $department;
    protected Employee $manager;

    protected function setUp(): void
    {
        parent::setUp();

        $this->department = Department::create([
            'name'        => 'IT',
            'description' => 'Information Technology',
        ]);

        // Manager is also an employee!
        $this->manager = Employee::create([
            'full_name'     => 'Test Manager',
            'employee_code' => 'M001',
            'department_id' => $this->department->id,
            'joining_date'  => '2015-01-01',
            'email'         => 'manager@test.com',
            'is_manager'    => true,
        ]);
    }

    /** @test */
    public function it_can_list_employees(): void
    {
        Employee::create([
            'full_name'     => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $this->department->id,
            'manager_id'    => $this->manager->id,
            'joining_date'  => '2020-01-01',
            'email'         => 'john@test.com',
        ]);

        $response = $this->getJson('/api/v1/employees');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => [
                             'id',
                             'full_name',
                             'employee_code',
                             'joining_date',
                             'department',
                             'manager',
                         ]
                     ],
                     'meta' => [
                         'current_page',
                         'last_page',
                         'total',
                     ]
                 ]);
    }

    /** @test */
    public function it_can_create_employee(): void
    {
        $response = $this->postJson('/api/v1/employees', [
            'full_name'     => 'Jane Doe',
            'employee_code' => 'E002',
            'department_id' => $this->department->id,
            'manager_id'    => $this->manager->id,
            'joining_date'  => '2024-01-01',
            'email'         => 'jane@test.com',
            'phone'         => '9000000001',
            'address'       => 'Test Address',
        ]);

        $response->assertStatus(201)
                 ->assertJson(['message' => 'Employee created successfully.']);

        $this->assertDatabaseHas('employees', [
            'full_name'     => 'Jane Doe',
            'employee_code' => 'E002',
        ]);
    }

    /** @test */
    public function it_validates_required_fields(): void
    {
        $response = $this->postJson('/api/v1/employees', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors([
                     'full_name',
                     'employee_code',
                     'department_id',
                     'joining_date',
                 ]);
    }

    /** @test */
    public function it_cannot_create_duplicate_employee_code(): void
    {
        Employee::create([
            'full_name'     => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $this->department->id,
            'joining_date'  => '2020-01-01',
        ]);

        $response = $this->postJson('/api/v1/employees', [
            'full_name'     => 'Another Person',
            'employee_code' => 'E001',
            'department_id' => $this->department->id,
            'joining_date'  => '2024-01-01',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['employee_code']);
    }

    /** @test */
    public function it_can_update_employee(): void
    {
        $employee = Employee::create([
            'full_name'     => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $this->department->id,
            'joining_date'  => '2020-01-01',
        ]);

        $response = $this->putJson("/api/v1/employees/{$employee->id}", [
            'full_name'     => 'John Updated',
            'employee_code' => 'E001',
            'department_id' => $this->department->id,
            'joining_date'  => '2020-01-01',
        ]);

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Employee updated successfully.']);

        $this->assertDatabaseHas('employees', [
            'full_name' => 'John Updated',
        ]);
    }

    /** @test */
    public function it_can_delete_employee(): void
    {
        $employee = Employee::create([
            'full_name'     => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $this->department->id,
            'joining_date'  => '2020-01-01',
        ]);

        $response = $this->deleteJson("/api/v1/employees/{$employee->id}");

        $response->assertStatus(200)
                 ->assertJson(['message' => 'Employee deleted successfully.']);

        $this->assertSoftDeleted('employees', ['id' => $employee->id]);
    }

    /** @test */
    public function it_can_search_employees(): void
    {
        Employee::create([
            'full_name'     => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $this->department->id,
            'joining_date'  => '2020-01-01',
        ]);

        Employee::create([
            'full_name'     => 'Jane Doe',
            'employee_code' => 'E002',
            'department_id' => $this->department->id,
            'joining_date'  => '2020-01-01',
        ]);

        $response = $this->getJson('/api/v1/employees?search=John');
        $data = $response->json('data');

        $this->assertCount(1, $data);
        $this->assertEquals('John Smith', $data[0]['full_name']);
    }

    /** @test */
    public function it_can_filter_by_department(): void
    {
        $otherDept = Department::create(['name' => 'HR']);

        Employee::create([
            'full_name'     => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $this->department->id,
            'joining_date'  => '2020-01-01',
        ]);

        Employee::create([
            'full_name'     => 'Jane Doe',
            'employee_code' => 'E002',
            'department_id' => $otherDept->id,
            'joining_date'  => '2020-01-01',
        ]);

        $response = $this->getJson("/api/v1/employees?department_id={$this->department->id}");
        $data = $response->json('data');

        $this->assertCount(1, $data);
        $this->assertEquals('John Smith', $data[0]['full_name']);
    }

    /** @test */
    public function manager_is_also_an_employee(): void
    {
        // Manager is an employee with is_manager = true
        $this->assertTrue($this->manager->is_manager);
        $this->assertInstanceOf(Employee::class, $this->manager);

        // Manager can have subordinates
        $employee = Employee::create([
            'full_name'     => 'John Smith',
            'employee_code' => 'E001',
            'department_id' => $this->department->id,
            'manager_id'    => $this->manager->id,
            'joining_date'  => '2020-01-01',
        ]);

        $this->assertCount(1, $this->manager->subordinates);
        $this->assertEquals($this->manager->id, $employee->manager->id);
    }
}