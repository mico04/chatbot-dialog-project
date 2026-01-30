<?php

namespace App\Services;

use App\Repositories\Contracts\EmployeeUserContract as EmployeeUserRepositoryContract;
use App\Services\Contracts\EmployeeUserServiceContract;

class EmployeeUserService implements EmployeeUserServiceContract{
    protected $employee_user_repository_contract;

    public function __construct(EmployeeUserRepositoryContract $employee_user_repository_contract){
        $this->employee_user_repository_contract = $employee_user_repository_contract;
    }

    public function showEmployeeUserAuthentication(string $employee_id, string $session_token): object {
        return $this->employee_user_repository_contract->showEmployeeUserAuthentication($employee_id, $session_token);
    }
}
