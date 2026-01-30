<?php

namespace App\Repositories\Contracts;

interface UserInputContract{
    public function store(array $data): object;
}
