<?php

namespace App\Services\Contracts;

interface EmployeeAuthorityModuleCategoryServiceContract{
    public function showAuthorityModuleCategory(string $employee_id): array;
    public function storeEmployeeAuthorityModuleCategory(array $data): object;
    public function updateEmployeeAuthorityModuleCategory(int $id, array $data): bool;
}
