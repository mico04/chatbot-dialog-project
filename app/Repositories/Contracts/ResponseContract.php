<?php

namespace App\Repositories\Contracts;

interface ResponseContract{
    public function store(array $data): object;
    public function updateUsingTagId(int $id, array $data): bool;
    public function restoreTagConnectedModel(int $id): bool;
}
