<?php

namespace App\Services\Contracts;

interface EmployerSectionEmailAddressServiceContract{
    public function storeEmployerSectionEmailAddress(array $data): object;
    public function updateEmployerSectionEmailAddress(int $id, array $data): bool;
    public function loadEmployerSectionEmailAddress(): array;
    public function deleteEmployerSectionEmailAddress(int $id): bool;
}
