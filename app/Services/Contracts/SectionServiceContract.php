<?php

namespace App\Services\Contracts;

interface SectionServiceContract{
    public function storeSection(array $data): object;
    public function loadSections(): array;
    public function showSection(int $id): object;
    public function deleteSection(int $id): bool;
    public function updateSection(int $id, array $data): bool;
}
