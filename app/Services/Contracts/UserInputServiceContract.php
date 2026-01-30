<?php

namespace App\Services\Contracts;

interface UserInputServiceContract{
    public function storeUserInput(array $data): object;
}
