<?php

namespace App\Services\Contracts;

interface EmployeeUserServiceContract{
    public function showEmployeeUserAuthentication(string $employee_id, string $session_token): object;
}
