<?php

namespace App\Repositories\Contracts;

interface SectionContract{
    public function store(array $data): object;
    public function load(): array;
    public function show(int $id): object;
    public function delete(int $id): bool;
    public function update(int $id, array $data): bool;
}
