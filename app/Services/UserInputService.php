<?php

namespace App\Services;

use App\Repositories\Contracts\UserInputContract as UserInputRepositoryContract;
use App\Services\Contracts\UserInputServiceContract;

class UserInputService implements UserInputServiceContract{
    protected $user_innput_repository_contract;

    public function __construct(UserInputRepositoryContract $user_innput_repository_contract){
        $this->user_innput_repository_contract = $user_innput_repository_contract;
    }

    public function storeUserInput(array $data): object {
        return $this->user_innput_repository_contract->store($data);
    }
}
