<?php

namespace App\Repositories\Contracts;

interface DialogContract{
    public function store(array $data): object;
    public function showUserInputSectionsDialogID(int $section_id): object;
    public function loadUserSectionFaqs(int $section_id): array;
    public function loadDialogs(): array;
    public function showUserSectionRobotResponse(int $section_id): object | int;
}
