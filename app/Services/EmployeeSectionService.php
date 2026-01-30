<?php

namespace App\Services;

use App\Repositories\Contracts\EmployeeSectionContract as EmployeeSectionRepositoryContract;
use App\Services\Contracts\EmployeeSectionServiceContract;

class EmployeeSectionService implements EmployeeSectionServiceContract{
    protected $employee_section_repository_contract;

    public function __construct(EmployeeSectionRepositoryContract $employee_section_repository_contract){
        $this->employee_section_repository_contract = $employee_section_repository_contract;
    }

     public function loadActiveEmployeeSections(): array{
        $employee_sections = $this->employee_section_repository_contract->loadActiveEmployeeSections();

        $data_storage = [];
        foreach ($employee_sections as $employee_section) {
            $data_storage[] = [
                'section_name' => $employee_section['section'],
                'section_code' => $employee_section['section_code']
            ];
        }
        return $data_storage;
    }
}
