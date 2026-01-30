<?php

namespace App\Repositories;

use App\Repositories\Contracts\ResponseContract;
use App\Models\Response;
use App\Repositories\BaseRepository;

class ResponseRepository extends BaseRepository implements ResponseContract{
    protected $model;
    public function __construct(Response $model){
        $this->model = $model;
    }
}
