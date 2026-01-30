<?php

namespace App\Services\Contracts;

interface EmployeeSysAuthorityModuleServiceContract{
    public function storeEmployeeSysAuthorityModule(array $data): object;
    public function showSysAuthorityModule(string $employee_id): array;
    public function updateSysAuthorityModule(int $id, array $data): bool;
}
