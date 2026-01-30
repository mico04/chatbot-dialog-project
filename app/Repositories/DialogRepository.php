<?php

namespace App\Repositories;

use App\Repositories\Contracts\DialogContract;
use App\Models\Dialog;
use App\Repositories\BaseRepository;

class DialogRepository extends BaseRepository implements DialogContract{
    protected $model;
    public function __construct(Dialog $model){
        $this->model = $model;
    }
}
