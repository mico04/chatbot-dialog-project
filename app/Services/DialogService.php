<?php

namespace App\Services;

use App\Repositories\Contracts\DialogContract as DialogRepositoryContract;
use App\Services\Contracts\DialogServiceContract;

class DialogService implements DialogServiceContract{
    protected $dialog_repository_contract;

    public function __construct(DialogRepositoryContract $dialog_repository_contract){
        $this->dialog_repository_contract = $dialog_repository_contract;
    }

    public function storeDialog(array $data): object {
        return $this->dialog_repository_contract->store($data);
    }

    public function showUserInputSectionsDialogID(int $section_id): object{
        return $this->dialog_repository_contract->showUserInputSectionsDialogID($section_id);
    }

    public function loadUserSectionFaqs(int $section_id): array{
        $section_robot_response = $this->dialog_repository_contract->showUserSectionRobotResponse($section_id);
        $dialogs = $this->dialog_repository_contract->loadUserSectionFaqs($section_robot_response->id);

        $dialogItems = [];
        foreach ($dialogs as $dialog) {
            $dialogItems[] = [
                'id' => $dialog['id'],
                'user_input_id' => $dialog['user_input_id'] ? $dialog['user_input_id'] : null,
                'user_input' => $dialog['user_input'] ? $dialog['user_input']['user_input'] : null,
                'robot_response_id' => $dialog['robot_response_id'] ? $dialog['robot_response_id'] : null,
                'robot_response' => $dialog['robot_response'] ? $dialog['robot_response']['robot_response'] : null,
                'parent_dialog_id' => $dialog['parent_dialog_id'],
            ];
        }

        $combined_data = [];

        // First, we will create an associative array to hold the robot responses by parent_dialog_id
        $robotResponses = [];

        // Loop through the data to populate the robot responses
        foreach ($dialogItems as $item) {
            if ($item['robot_response'] !== null) {
                $robotResponses[$item['parent_dialog_id']]['robot_response'] = $item['robot_response'];
                $robotResponses[$item['parent_dialog_id']]['id'] = $item['id'];
            }
        }

        // Now, loop through the data again to combine user inputs with their corresponding robot responses
        foreach ($dialogItems as $item) {
            if ($item['user_input'] !== null) {
                $combined_data[] = [
                    'id' => $robotResponses[$item['id']]['id'] ?? null,
                    'dialog_robot_response_id' => $robotResponses[$item['id']]['id'] ?? null,
                    'user_input' => $item['user_input'],
                    'label' => $item['user_input'],
                    'icon' =>  'pi pi-user',
                    'dialog_user_input_id' => $item['id'],
                    'robot_response' => $robotResponses[$item['id']]['robot_response'] ?? null,
                    'parent_dialog_id' => $item['parent_dialog_id'],
                ];
            }
        }
        return $dialogs;
    }

    public function buildTree(array $elements, $parentId) {
        $branch = [];

        foreach ($elements as $element) {
            if ($element['parent_dialog_id'] == $parentId){
                $children = $this->buildTree($elements, $element['id']);
                if ($children) {
                    $element['children'] = $children;
                }
                $branch[] = $element;
            }
        }

        return $branch;
    }

    public function buildTreeForUserRole(array $elements, $parentId) {
        $branch = [];

        foreach ($elements as $element) {
            if ($element['parent_dialog_id'] == $parentId) {
                $children = $this->buildTreeForUserRole($elements, $element['id']);
                if ($children) {
                    $element['user_response'] = $children;
                }
                $branch[] = $element;
            }
        }

        return $branch;
    }

    public function loadDialogs(): array{
        $dialogs = $this->dialog_repository_contract->loadDialogs();

        $dialogItems = [];

        foreach ($dialogs as $dialog) {
            $dialogItems[] = [
                'id' => $dialog['id'],
                'user_input' => $dialog['user_input'] ? $dialog['user_input']['user_input'] : null,
                'robot_response' => $dialog['robot_response'] ? $dialog['robot_response']['robot_response'] : null,
                'parent_dialog_id' => $dialog['parent_dialog_id'],
            ];
        }

        return $this->buildTree($dialogItems, null);
    }


}
