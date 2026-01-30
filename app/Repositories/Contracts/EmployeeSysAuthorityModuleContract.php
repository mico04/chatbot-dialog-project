<?php

namespace App\Repositories\Contracts;

interface EmployeeSysAuthorityModuleContract{
    public function store(array $data): object;
    public function showSysAuthorityModule(string $employee_id): array;
    public function update(int $id, array $data): bool;
}
