<?php

namespace App\Repositories\Contracts;

interface EmployeeAuthorityModuleCategoryContract{
    public function store(array $data): object;
    public function update(int $id, array $data): bool;
    public function showAuthorityModuleCategory(string $employee_id): array;
}
