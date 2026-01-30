<?php

namespace App\Services;

use App\Repositories\Contracts\UserContract as UserRepositoryContract;
use App\Services\Contracts\UserServiceContract;

class UserService implements UserServiceContract{
    protected $user_repository_contract;

    public function __construct(UserRepositoryContract $user_repository_contract){
        $this->user_repository_contract = $user_repository_contract;
    }

    public function storeUser(array $data): object {
        return $this->user_repository_contract->store($data);
    }

    public function updateUser(string $id, array $data): bool{
        return $this->user_repository_contract->updateUser($id, $data);
    }

    public function loadUsers(): array{
        $data_storage = [];
        $number = 1;
        $users = $this->user_repository_contract->loadUsers();
        usort($users, fn($a, $b) => "{$a['employee_masterlist']['emp_first_name']} {$a['employee_masterlist']['emp_last_name']}" <=> "{$b['employee_masterlist']['emp_first_name']} {$b['employee_masterlist']['emp_last_name']}");
        foreach ($users as $user) {
            $data_storage[] = [
                'number' => $number,
                'employee_id' => $user['employee_id'],
                'section_id' => $user['section_id'],
                'section_code' => $user['section']['section_code'],
                'full_name' => "{$user['employee_masterlist']['emp_first_name']} {$user['employee_masterlist']['emp_last_name']}",
                'emp_photo' => $user['employee_masterlist']['emp_photo'],
                'is_admin' => $user['is_admin'],
            ];
            $number++;
        }
        return $data_storage;
    }

    public function showUser(string $employee_id): array{
        $data_storage = [];
        $user = $this->user_repository_contract->showUser($employee_id);
        if(!empty($user)){
            $data_storage = [
                "employee_id" => $user[0]['employee_id'],
                "section_id" => $user[0]['section_id'],
                "is_admin" => $user[0]['is_admin'],
                "full_name" => "{$user[0]['employee_masterlist']['emp_first_name']} {$user[0]['employee_masterlist']['emp_last_name']}",
                "section_code" => $user[0]['section']['section_code'],
                "section_name" => $user[0]['section']['section_name'],
                "emp_photo" => $user[0]['employee_masterlist']['emp_photo']
            ];
        }
        return $data_storage;
    }

    public function deleteUser(string $employee_id): bool{
        return $this->user_repository_contract->deleteUser($employee_id);
    }
}
