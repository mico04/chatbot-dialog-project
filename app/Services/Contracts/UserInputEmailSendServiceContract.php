<?php

namespace App\Services\Contracts;

interface UserInputEmailSendServiceContract{
    public function storeUserInputEmailSend(array $data): object;
    public function updateUserInputEmailSendUsingTagId(int $id, array $data): bool;
    public function deleteUserInputEmailSend(int $id): bool;
}
