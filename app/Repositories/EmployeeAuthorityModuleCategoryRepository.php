<?php

namespace App\Repositories;

use App\Repositories\Contracts\EmployeeAuthorityModuleCategoryContract;
use App\Models\EmployeeAuthorityModuleCategory;
use App\Repositories\BaseRepository;

class EmployeeAuthorityModuleCategoryRepository extends BaseRepository implements EmployeeAuthorityModuleCategoryContract{
    protected $model;
    public function __construct(EmployeeAuthorityModuleCategory $model){
        $this->model = $model;
    }
}
