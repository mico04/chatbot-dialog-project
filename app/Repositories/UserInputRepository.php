<?php

namespace App\Repositories;

use App\Repositories\Contracts\UserInputContract;
use App\Models\UserInput;
use App\Repositories\BaseRepository;

class UserInputRepository extends BaseRepository implements UserInputContract{
    protected $model;
    public function __construct(UserInput $model){
        $this->model = $model;
    }
}
