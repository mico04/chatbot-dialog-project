<?php

namespace App\Services\Contracts;

interface RobotResponseServiceContract{
    public function storeRobotResponse(array $data): object;
}
