<?php

namespace App\Repositories\Contracts;

interface UserInputEmailSendContract{
    public function store(array $data): object;
    public function updateUsingTagId(int $id, array $data): bool;
    public function deleteUserInputEmailSend(int $id): bool;
}
