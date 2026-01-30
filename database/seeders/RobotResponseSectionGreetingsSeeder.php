<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Services\RobotResponseService;
use App\Services\DialogService;
use App\Services\SectionService;

class RobotResponseSectionGreetingsSeeder extends Seeder
{
    protected $section_service;
    protected $dialog_service;
    protected $robot_response_service;

    public function __construct(
        RobotResponseService $robot_response_service,
        DialogService $dialog_service,
        SectionService $section_service
    ){
        $this->robot_response_service = $robot_response_service;
        $this->dialog_service = $dialog_service;
        $this->section_service = $section_service;
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sections = $this->section_service->loadSections();
        foreach ($sections as $section) {
            $robot_response_data = [
                'robot_response' => "Please select {$section['section_code']} FAQ:",
                'created_by' => 'sample',
            ];
            $robot_response = $this->robot_response_service->storeRobotResponse($robot_response_data);

            $user_input_section_dialog = $this->dialog_service->showUserInputSectionsDialogID($section['id']);

            $dialog_data = [
                'user_input_id' => null,
                'robot_response_id' => $robot_response['id'],
                'parent_dialog_id' => $user_input_section_dialog['id'],
                'section_id' => $section['id'],
            ];

            $this->dialog_service->storeDialog($dialog_data);
        }
    }
}
