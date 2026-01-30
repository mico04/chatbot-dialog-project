<?php

namespace App\Services;

use App\Repositories\Contracts\EmployeeAuthorityModuleCategoryContract as EmployeeAuthorityModuleCategoryRepositoryContract;
use App\Services\Contracts\EmployeeAuthorityModuleCategoryServiceContract;

class EmployeeAuthorityModuleCategoryService implements EmployeeAuthorityModuleCategoryServiceContract{
    protected $employee_authority_module_category_contract;

    public function __construct(EmployeeAuthorityModuleCategoryRepositoryContract $employee_authority_module_category_contract){
        $this->employee_authority_module_category_contract = $employee_authority_module_category_contract;
    }

    public function showAuthorityModuleCategory(string $employee_id): array {
        return $this->employee_authority_module_category_contract->showAuthorityModuleCategory($employee_id);
    }

    public function storeEmployeeAuthorityModuleCategory(array $data): object{
        return $this->employee_authority_module_category_contract->store($data);
    }

    public function updateEmployeeAuthorityModuleCategory(int $id, array $data): bool{
        return $this->employee_authority_module_category_contract->update($id, $data);
    }
}
