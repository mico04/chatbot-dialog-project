<?php

namespace App\Repositories\Contracts;

interface TagContract{
    public function store(array $data): object;
    public function loadTags(): array;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function loadDeletedTagsPerSection(int $section_id, string $context_filter, string $employee_id): array;
    public function updateTagForRecovery(int $id, array $data): bool;
    public function loadTagsPerSection(int $section_id): array;
    public function loadTagsPerDateRange(string $date_from, string $date_to): array;
    public function showTag(int $id): array;
    public function loadFaqsPerSection(string $section_code): array;
    public function loadFaqsPerDateRangeAndSection(array $section_code_context_filters, string $date_from, string $date_to): array;
    public function restoreTag(int $id): bool;
}
