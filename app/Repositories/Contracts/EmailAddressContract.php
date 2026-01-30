<?php

namespace App\Repositories\Contracts;

interface EmailAddressContract{
    public function store(array $data): object;
    public function load(): array;
    public function update(int $id, array $data): bool;
    public function loadEmailAddresses(): array;
    public function loadSectionEmailAddresses(int $section_id): array;
    public function delete(int $id): bool;
}
