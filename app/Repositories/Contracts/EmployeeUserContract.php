<?php

namespace App\Repositories\Contracts;

interface EmployeeUserContract{
    public function showEmployeeUserAuthentication(string $employee_id, string $session_token): object;
}
