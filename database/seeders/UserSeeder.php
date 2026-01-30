<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Services\UserService;
use App\Http\Controllers\EmployeeAuthorityModuleCategoryController;
use App\Http\Controllers\EmployeeSysAuthorityModuleController;

class UserSeeder extends Seeder
{
    protected $user_service;
    protected $employee_authority_module_category_controller;
    protected $employee_sys_authority_module_controller;

    public function __construct(
        UserService $user_service,
        EmployeeAuthorityModuleCategoryController $employee_authority_module_category_controller,
        EmployeeSysAuthorityModuleController $employee_sys_authority_module_controller
    ){
        $this->user_service = $user_service;
        $this->employee_authority_module_category_controller = $employee_authority_module_category_controller;
        $this->employee_sys_authority_module_controller = $employee_sys_authority_module_controller;
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                "employee_id" => 'sample',
                "section_id" => 1,
                "is_admin" => true,
            ],
        ];

        foreach ($users as $user) {
            $this->user_service->storeUser($user);
            $this->employee_sys_authority_module_controller->showSysAuthorityModule($user['employee_id'], 'store');
        }
    }
}
