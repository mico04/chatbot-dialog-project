<?php

namespace App\Repositories;

use App\Repositories\Contracts\EmployeeUserContract;
use App\Models\EmployeeUser;
use App\Repositories\BaseRepository;

class EmployeeUserRepository extends BaseRepository implements EmployeeUserContract{
    protected $model;
    public function __construct(EmployeeUser $model){
        $this->model = $model;
    }
}
