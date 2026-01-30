<?php

namespace App\Services;

use App\Repositories\Contracts\ResponseContract as ResponseRepositoryContract;
use App\Services\Contracts\ResponseServiceContract;

class ResponseService implements ResponseServiceContract{
    protected $response_repository_contract;

    public function __construct(ResponseRepositoryContract $response_repository_contract){
        $this->response_repository_contract = $response_repository_contract;
    }

    public function storeResponse(array $data): object {
        return $this->response_repository_contract->store($data);
    }

    public function updateResponse(int $id, array $data): bool {
        return $this->response_repository_contract->updateUsingTagId($id, $data);
    }

    public function restoreTagResponse(int $id): bool{
        return $this->response_repository_contract->restoreTagConnectedModel($id);
    }
}
