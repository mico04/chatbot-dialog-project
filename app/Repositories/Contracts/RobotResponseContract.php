<?php

namespace App\Repositories\Contracts;

interface RobotResponseContract{
    public function store(array $data): object;
}
