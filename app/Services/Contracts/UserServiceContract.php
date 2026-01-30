<?php

namespace App\Services\Contracts;

interface UserServiceContract{
    public function storeUser(array $data): object;
    public function updateUser(string $id, array $data): bool;
    public function loadUsers(): array;
    public function showUser(string $employee_id): array;
    public function deleteUser(string $employee_id): bool;
}
