<?php

namespace App\Services\Contracts;

interface ResponseServiceContract{
    public function storeResponse(array $data): object;
    public function updateResponse(int $id, array $data): bool;
    public function restoreTagResponse(int $id): bool;
}
