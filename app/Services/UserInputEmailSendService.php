<?php

namespace App\Services;

use App\Repositories\Contracts\UserInputEmailSendContract as UserInputEmailSendRepositoryContract;
use App\Services\Contracts\UserInputEmailSendServiceContract;

class UserInputEmailSendService implements UserInputEmailSendServiceContract{
    protected $email_send_repository_contract;

    public function __construct(UserInputEmailSendRepositoryContract $email_send_repository_contract){
        $this->email_send_repository_contract = $email_send_repository_contract;
    }

    public function storeUserInputEmailSend(array $data): object {
        return $this->email_send_repository_contract->store($data);
    }

    public function updateUserInputEmailSendUsingTagId(int $id, array $data): bool{
        return $this->email_send_repository_contract->updateUsingTagId($id, $data);
    }

    public function deleteUserInputEmailSend(int $id): bool{
        return $this->email_send_repository_contract->deleteUserInputEmailSend($id);
    }
}
