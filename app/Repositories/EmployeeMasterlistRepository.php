<?php

namespace App\Repositories;

use App\Repositories\Contracts\EmployeeMasterlistContract;
use App\Models\EmployeeMasterlist;
use App\Repositories\BaseRepository;

class EmployeeMasterlistRepository extends BaseRepository implements EmployeeMasterlistContract{
    protected $model;
    public function __construct(EmployeeMasterlist $model){
        $this->model = $model;
    }
}
