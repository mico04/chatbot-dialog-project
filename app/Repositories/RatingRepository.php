<?php

namespace App\Repositories;

use App\Repositories\Contracts\RatingContract;
use App\Models\Rating;
use App\Repositories\BaseRepository;

class RatingRepository extends BaseRepository implements RatingContract{
    protected $model;
    public function __construct(Rating $model){
        $this->model = $model;
    }
}
