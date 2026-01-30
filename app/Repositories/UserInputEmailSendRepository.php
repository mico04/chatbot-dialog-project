<?php

namespace App\Repositories;

use App\Repositories\Contracts\UserInputEmailSendContract;
use App\Models\UserInputEmailSend;
use App\Repositories\BaseRepository;

class UserInputEmailSendRepository extends BaseRepository implements UserInputEmailSendContract{
    protected $model;
    public function __construct(UserInputEmailSend $model){
        $this->model = $model;
    }
}
