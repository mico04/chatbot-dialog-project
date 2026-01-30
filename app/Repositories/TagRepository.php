<?php

namespace App\Repositories;

use App\Repositories\Contracts\TagContract;
use App\Models\Tag;
use App\Repositories\BaseRepository;

class TagRepository extends BaseRepository implements TagContract{
    protected $model;
    public function __construct(Tag $model){
        $this->model = $model;
    }
}
