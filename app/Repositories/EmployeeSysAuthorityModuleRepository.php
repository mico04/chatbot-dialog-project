<?php

namespace App\Repositories;

use App\Repositories\Contracts\EmployeeSysAuthorityModuleContract;
use App\Models\EmployeeSysAuthorityModule;
use App\Repositories\BaseRepository;

class EmployeeSysAuthorityModuleRepository extends BaseRepository implements EmployeeSysAuthorityModuleContract{
    protected $model;
    public function __construct(EmployeeSysAuthorityModule $model){
        $this->model = $model;
    }
}
