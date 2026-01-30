<?php

namespace App\Repositories;

use App\Repositories\Contracts\EmployerSectionEmailAddressContract;
use App\Models\EmployerSectionEmailAddress;
use App\Repositories\BaseRepository;

class EmployerSectionEmailAddressRepository extends BaseRepository implements EmployerSectionEmailAddressContract{
    protected $model;
    public function __construct(EmployerSectionEmailAddress $model){
        $this->model = $model;
    }
}
