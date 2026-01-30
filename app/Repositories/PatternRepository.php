<?php

namespace App\Repositories;

use App\Repositories\Contracts\PatternContract;
use App\Models\Pattern;
use App\Repositories\BaseRepository;

class PatternRepository extends BaseRepository implements PatternContract{
    protected $model;
    public function __construct(Pattern $model){
        $this->model = $model;
    }
}
