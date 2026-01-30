<?php

namespace App\Repositories;

use App\Repositories\Contracts\UserContract;
use App\Models\User;
use App\Repositories\BaseRepository;

class UserRepository extends BaseRepository implements UserContract{
    protected $model;
    public function __construct(User $model){
        $this->model = $model;
    }
}
