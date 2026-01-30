<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Services\RobotResponseService;
use App\Services\DialogService;

class RobotGreetingsSeeder extends Seeder
{
    protected $robot_response_service;
    protected $dialog_service;

    public function __construct(
        RobotResponseService $robot_response_service,
        DialogService $dialog_service
    ){
        $this->robot_response_service = $robot_response_service;
        $this->dialog_service = $dialog_service;
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $robot_response_data = [
            'robot_response' => "Hello there! I'm your friendly assistant, here to help with anything you need. How can I assist you today?",
            'created_by' => 'sample',
        ];
        $robot_response = $this->robot_response_service->storeRobotResponse($robot_response_data);

        $dialog_data = [
            'user_input_id' => null,
            'robot_response_id' => $robot_response['id'],
            'parent_dialog_id' => null,
            'section_id' => null,
        ];
        $this->dialog_service->storeDialog($dialog_data);
    }
}
