<?php

namespace App\Repositories;

use App\Repositories\Contracts\EmailAddressContract;
use App\Models\EmailAddress;
use App\Repositories\BaseRepository;

class EmailAddressRepository extends BaseRepository implements EmailAddressContract{
    protected $model;
    public function __construct(EmailAddress $model){
        $this->model = $model;
    }
}
