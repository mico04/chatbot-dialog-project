<?php

namespace App\Repositories;

use App\Repositories\Contracts\EmployeeSectionContract;
use App\Models\EmployeeSection;
use App\Repositories\BaseRepository;

class EmployeeSectionRepository extends BaseRepository implements EmployeeSectionContract{
    protected $model;
    public function __construct(EmployeeSection $model){
        $this->model = $model;
    }
}
