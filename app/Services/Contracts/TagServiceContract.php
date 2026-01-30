<?php

namespace App\Services\Contracts;

interface TagServiceContract{
    public function storeTag(array $data): object;
    public function loadTags(): array;
    public function loadFaqs(): array;
    public function loadTagsPerSection(int $section_id): array;
    public function updateTag(int $id, array $data): bool;
    public function deleteTag(int $id): bool;
    public function loadDeletedTagsPerSection(int $section_id, string $context_filter, string $employee_id): array;
    public function loadCountTagsPerSection(int $section_id): array;
    public function updateTagForRecovery(int $id, array $data): bool;
    public function loadTagsPerDateRange(string $date_from, string $date_to): array;
    public function showTag(int $id): array;
    public function loadFaqsPerSection(string $section_code): array;
    public function loadFaqsPerDateRangeAndSection(array $section_code_context_filters, string $date_from, string $date_to): array;
    public function restoreTag(int $id): bool;
}
