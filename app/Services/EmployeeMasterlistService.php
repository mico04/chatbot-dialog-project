<?php

namespace App\Services;

use App\Repositories\Contracts\EmployeeMasterlistContract as EmployeeMasterlistRepositoryContract;
use App\Services\Contracts\EmployeeMasterlistServiceContract;
use App\Http\Resources\EmployeeMasterlistResource;

class EmployeeMasterlistService implements EmployeeMasterlistServiceContract{
    protected $employee_masterlist_repository_contract;

    public function __construct(EmployeeMasterlistRepositoryContract $employee_masterlist_repository_contract){
        $this->employee_masterlist_repository_contract = $employee_masterlist_repository_contract;
    }

    public function loadEmployeesPerSection(string $section_code): array{
        return  EmployeeMasterlistResource::collection($this->employee_masterlist_repository_contract->loadEmployeesPerSection($section_code))->toArray(request());
    }
}
