<?php

namespace Database\Seeders;

use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        // Create managers first (they are employees with is_manager = true)
        $managers = [
            ['full_name' => 'Michael Lee',  'employee_code' => 'M001', 'department_id' => 1, 'joining_date' => '2015-01-10', 'email' => 'michael.lee@company.com',  'phone' => '9876543210', 'is_manager' => true],
            ['full_name' => 'Sarah Miller', 'employee_code' => 'M002', 'department_id' => 2, 'joining_date' => '2015-02-15', 'email' => 'sarah.miller@company.com', 'phone' => '9876543211', 'is_manager' => true],
            ['full_name' => 'David Clark',  'employee_code' => 'M003', 'department_id' => 3, 'joining_date' => '2015-03-20', 'email' => 'david.clark@company.com',  'phone' => '9876543212', 'is_manager' => true],
            ['full_name' => 'Emily White',  'employee_code' => 'M004', 'department_id' => 4, 'joining_date' => '2015-04-25', 'email' => 'emily.white@company.com',  'phone' => '9876543213', 'is_manager' => true],
            ['full_name' => 'Robert Hall',  'employee_code' => 'M005', 'department_id' => 5, 'joining_date' => '2015-05-30', 'email' => 'robert.hall@company.com',  'phone' => '9876543214', 'is_manager' => true],
            ['full_name' => 'Anna King',    'employee_code' => 'M006', 'department_id' => 6, 'joining_date' => '2015-06-15', 'email' => 'anna.king@company.com',    'phone' => '9876543215', 'is_manager' => true],
            ['full_name' => 'James Carter', 'employee_code' => 'M007', 'department_id' => 1, 'joining_date' => '2015-07-20', 'email' => 'james.carter@company.com', 'phone' => '9876543216', 'is_manager' => true],
            ['full_name' => 'Laura Scott',  'employee_code' => 'M008', 'department_id' => 2, 'joining_date' => '2015-08-25', 'email' => 'laura.scott@company.com',  'phone' => '9876543217', 'is_manager' => true],
        ];

        foreach ($managers as $mgr) {
            Employee::create($mgr);
        }

        // Create regular employees
        $employees = [
            ['full_name' => 'John Smith',      'employee_code' => 'E001', 'department_id' => 1, 'manager_id' => 1, 'joining_date' => '2020-02-15', 'email' => 'john.smith@company.com',      'phone' => '9000000001', 'address' => '101 Main Street, Mumbai'],
            ['full_name' => 'Emma Johnson',    'employee_code' => 'E002', 'department_id' => 2, 'manager_id' => 2, 'joining_date' => '2019-05-10', 'email' => 'emma.johnson@company.com',    'phone' => '9000000002', 'address' => '202 Park Avenue, Delhi'],
            ['full_name' => 'Michael Brown',   'employee_code' => 'E003', 'department_id' => 3, 'manager_id' => 3, 'joining_date' => '2021-08-22', 'email' => 'michael.brown@company.com',   'phone' => '9000000003', 'address' => '303 Tech Road, Bangalore'],
            ['full_name' => 'Sophia Davis',    'employee_code' => 'E004', 'department_id' => 4, 'manager_id' => 4, 'joining_date' => '2018-11-05', 'email' => 'sophia.davis@company.com',    'phone' => '9000000004', 'address' => '404 Market Lane, Chennai'],
            ['full_name' => 'Daniel Wilson',   'employee_code' => 'E005', 'department_id' => 5, 'manager_id' => 5, 'joining_date' => '2022-03-18', 'email' => 'daniel.wilson@company.com',   'phone' => '9000000005', 'address' => '505 Finance Blvd, Pune'],
            ['full_name' => 'Olivia Martinez', 'employee_code' => 'E006', 'department_id' => 6, 'manager_id' => 6, 'joining_date' => '2017-06-24', 'email' => 'olivia.martinez@company.com', 'phone' => '9000000006', 'address' => '606 Operations Way, Hyderabad'],
            ['full_name' => 'James Taylor',    'employee_code' => 'E007', 'department_id' => 1, 'manager_id' => 7, 'joining_date' => '2020-09-30', 'email' => 'james.taylor@company.com',    'phone' => '9000000007', 'address' => '707 Sales Drive, Ahmedabad'],
            ['full_name' => 'Ava Thompson',    'employee_code' => 'E008', 'department_id' => 2, 'manager_id' => 8, 'joining_date' => '2019-12-12', 'email' => 'ava.thompson@company.com',    'phone' => '9000000008', 'address' => '808 HR Street, Surat'],
            ['full_name' => 'Liam Anderson',   'employee_code' => 'E009', 'department_id' => 3, 'manager_id' => 3, 'joining_date' => '2023-01-15', 'email' => 'liam.anderson@company.com',   'phone' => '9000000009', 'address' => '909 Dev Nagar, Noida'],
            ['full_name' => 'Isabella Garcia', 'employee_code' => 'E010', 'department_id' => 4, 'manager_id' => 4, 'joining_date' => '2022-07-20', 'email' => 'isabella.garcia@company.com', 'phone' => '9000000010', 'address' => '110 Campaign St, Jaipur'],
            ['full_name' => 'Noah Martinez',   'employee_code' => 'E011', 'department_id' => 5, 'manager_id' => 5, 'joining_date' => '2021-04-10', 'email' => 'noah.martinez@company.com',   'phone' => '9000000011', 'address' => '211 Ledger Rd, Lucknow'],
            ['full_name' => 'Mia Robinson',    'employee_code' => 'E012', 'department_id' => 6, 'manager_id' => 6, 'joining_date' => '2020-11-01', 'email' => 'mia.robinson@company.com',    'phone' => '9000000012', 'address' => '312 Ops Avenue, Kochi'],
        ];

        foreach ($employees as $emp) {
            Employee::create($emp);
        }
    }
}