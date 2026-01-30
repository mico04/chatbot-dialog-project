<?php

namespace App\Services;

use App\Repositories\Contracts\LogActivityContract as LogActivityRepositoryContract;
use App\Services\Contracts\LogActivityServiceContract;

class LogActivityService implements LogActivityServiceContract{
    protected $log_activity_repository_contract;

    public function __construct(LogActivityRepositoryContract $log_activity_repository_contract){
        $this->log_activity_repository_contract = $log_activity_repository_contract;
    }

    public function storeLogActivity(array $data): object {
        return $this->log_activity_repository_contract->store($data);
    }

    public function storeLogActivityPerApi(object $request_data, string $subject, string $status, string $message, string $employee_id_log): object {
        $data = [
            'url' => $request_data->url(),
            'method' => $request_data->method(),
            'ip' => $request_data->ip(),
            'agent' => $request_data->header('User-Agent'),
            'subject' => $subject,
            'status' => $status,
            'message' => $message,
            'employee_id' => $employee_id_log
        ];
        return $this->log_activity_repository_contract->store($data);
    }

    public function loadLogActivitiesByDate(string $date_from, string $date_to): array{
        $data_storage = [];
        $number = 1;
        $log_activities = $this->log_activity_repository_contract->loadLogActivitiesByDate($date_from, $date_to);
        foreach ($log_activities as $log_activity) {
            $data_storage[] = [
                'number' => $number,
                'subject' => $log_activity['subject'],
                'status' => $log_activity['status'],
                'url' => $log_activity['url'],
                'method' => $log_activity['method'],
                'ip' => $log_activity['ip'],
                'agent' => $log_activity['agent'],
                'full_name' => $log_activity['employee_masterlist'] !== NULL ? "{$log_activity['employee_masterlist']['emp_first_name']} {$log_activity['employee_masterlist']['emp_last_name']}" : 'Guest User',
                'created_at' => $log_activity['created_at'],
            ];
            $number++;
        }
        return $data_storage;
    }
}
