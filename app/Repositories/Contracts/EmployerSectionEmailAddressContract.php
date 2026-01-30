<?php

namespace App\Repositories\Contracts;

interface EmployerSectionEmailAddressContract{
    public function store(array $data): object;
    public function update(int $id, array $data): bool;
    public function load(): array;
    public function delete(int $id): bool;
}
