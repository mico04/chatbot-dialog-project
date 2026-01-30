<?php

namespace App\Services;

use App\Repositories\Contracts\PatternContract as PatternRepositoryContract;
use App\Services\Contracts\PatternServiceContract;

class PatternService implements PatternServiceContract{
    protected $pattern_repository_contract;

    public function __construct(PatternRepositoryContract $pattern_repository_contract){
        $this->pattern_repository_contract = $pattern_repository_contract;
    }

    public function storePattern(array $data): object {
        return $this->pattern_repository_contract->store($data);
    }

    public function updatePattern(int $id, array $data): bool{
        return $this->pattern_repository_contract->updateUsingTagId($id, $data);
    }

    public function restoreTagPattern(int $id): bool{
        return $this->pattern_repository_contract->restoreTagConnectedModel($id);
    }
}
