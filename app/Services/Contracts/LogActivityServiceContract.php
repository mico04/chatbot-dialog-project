<?php

namespace App\Services\Contracts;

interface LogActivityServiceContract{
    public function storeLogActivity(array $data): object;
    public function loadLogActivitiesByDate(string $date_from, string $date_to): array;
    public function storeLogActivityPerApi(object $request_data, string $subject, string $status, string $message, string $employee_id_log): object;
}
