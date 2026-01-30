<?php

namespace App\Repositories\Contracts;

interface LogActivityContract{
    public function store(array $data): object;
    public function loadDataByDate(string $date_from, string $date_to): array;
    public function loadLogActivitiesByDate(string $date_from, string $date_to): array;
}
