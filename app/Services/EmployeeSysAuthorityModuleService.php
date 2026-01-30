<?php

namespace App\Services;

use App\Repositories\Contracts\EmployeeSysAuthorityModuleContract as EmployeeSysAuthorityModuleRepositoryContract;
use App\Services\Contracts\EmployeeSysAuthorityModuleServiceContract;

class EmployeeSysAuthorityModuleService implements EmployeeSysAuthorityModuleServiceContract{
    protected $employee_sys_authority_module_repository_contract;

    public function __construct(EmployeeSysAuthorityModuleRepositoryContract $employee_sys_authority_module_repository_contract){
        $this->employee_sys_authority_module_repository_contract = $employee_sys_authority_module_repository_contract;
    }

    public function storeEmployeeSysAuthorityModule(array $data): object{
        return $this->employee_sys_authority_module_repository_contract->store($data);
    }

    public function showSysAuthorityModule(string $employee_id): array{
        return $this->employee_sys_authority_module_repository_contract->showSysAuthorityModule($employee_id);
    }

    public function updateSysAuthorityModule(int $id, array $data): bool{
        return $this->employee_sys_authority_module_repository_contract->update($id, $data);
    }
}
