<?php

namespace App\Services\Contracts;

interface EmployeeMasterlistServiceContract{
    public function loadEmployeesPerSection(string $section_code): array;
}
