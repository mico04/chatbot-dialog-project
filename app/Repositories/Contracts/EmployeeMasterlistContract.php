<?php

namespace App\Repositories\Contracts;

interface EmployeeMasterlistContract{
    public function loadEmployeesPerSection(string $section_code): object;
}
