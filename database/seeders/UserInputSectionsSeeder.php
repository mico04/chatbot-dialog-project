<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Services\SectionService;
use App\Services\UserInputService;
use App\Services\DialogService;
class UserInputSectionsSeeder extends Seeder
{
    protected $section_service;
    protected $dialog_service;
    protected $user_input_service;

    public function __construct(
        UserInputService $user_input_service,
        DialogService $dialog_service,
        SectionService $section_service
    ){
        $this->user_input_service = $user_input_service;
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
            $user_input_data = [
                'user_input' => $section['section_code'],
                'created_by' => 'sample',
            ];
            $user_input = $this->user_input_service->storeUserInput($user_input_data);

            $dialog_data = [
                'user_input_id' => $user_input['id'],
                'robot_response_id' => null,
                'parent_dialog_id' => 1,
                'section_id' => $section['id'],
            ];
            $this->dialog_service->storeDialog($dialog_data);
        }
    }
}
