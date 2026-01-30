<?php

namespace App\Repositories;

use App\Repositories\Contracts\RobotResponseContract;
use App\Models\RobotResponse;
use App\Repositories\BaseRepository;

class RobotResponseRepository extends BaseRepository implements RobotResponseContract{
    protected $model;
    public function __construct(RobotResponse $model){
        $this->model = $model;
    }
}
