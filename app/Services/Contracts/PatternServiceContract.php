<?php

namespace App\Services\Contracts;

interface PatternServiceContract{
    public function storePattern(array $data): object;
    public function updatePattern(int $id, array $data): bool;
    public function restoreTagPattern(int $id): bool;
}
