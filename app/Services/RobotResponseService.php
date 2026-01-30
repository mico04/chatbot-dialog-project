<?php

namespace App\Services;

use App\Repositories\Contracts\RobotResponseContract as RobotResponseRepositoryContract;
use App\Services\Contracts\RobotResponseServiceContract;

class RobotResponseService implements RobotResponseServiceContract{
    protected $robot_response_repository_contract;

    public function __construct(RobotResponseRepositoryContract $robot_response_repository_contract){
        $this->robot_response_repository_contract = $robot_response_repository_contract;
    }

    public function storeRobotResponse(array $data): object {
        return $this->robot_response_repository_contract->store($data);
    }
}
