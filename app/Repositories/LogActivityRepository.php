<?php

namespace App\Repositories;

use App\Repositories\Contracts\LogActivityContract;
use App\Models\LogActivity;
use App\Repositories\BaseRepository;

class LogActivityRepository extends BaseRepository implements LogActivityContract{
    protected $model;
    public function __construct(LogActivity $model){
        $this->model = $model;
    }
}
