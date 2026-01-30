<?php

namespace App\Services\Contracts;

interface DialogServiceContract{
    public function storeDialog(array $data): object;
    public function showUserInputSectionsDialogID(int $section_id): object;
    public function loadUserSectionFaqs(int $section_id): array;
    public function loadDialogs(): array;
}
