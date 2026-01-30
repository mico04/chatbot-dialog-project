<?php

namespace App\Services\Contracts;

interface EmailAddressServiceContract{
    public function storeEmailAddress(array $data): object;
    public function loadEmailAddresses(): array;
    public function updateEmailAddress(int $id, array $data): bool;
    public function deleteEmailAddress(int $id): bool;
    public function loadSectionEmailAddresses(int $section_id): array;

}
