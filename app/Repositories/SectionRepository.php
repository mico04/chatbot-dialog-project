<?php

namespace App\Repositories;

use App\Repositories\Contracts\SectionContract;
use App\Models\Section;
use App\Repositories\BaseRepository;

class SectionRepository extends BaseRepository implements SectionContract{
    protected $model;
    public function __construct(Section $model){
        $this->model = $model;
    }
}
