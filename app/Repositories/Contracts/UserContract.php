<?php

namespace App\Repositories\Contracts;

interface UserContract{
    public function store(array $data): object;
    public function update(int $id, array $data): bool;
    public function updateUser(string $id, array $data): bool;
    public function loadUsers(): array;
    public function showUser(string $employee_id): array;
    public function deleteUser(string $employee_id): bool;
}
