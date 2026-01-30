<?php

namespace App\Repositories\Contracts;

interface BaseContract {
    public function store(array $data): object;
    public function load(): array;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function show(int $id): object;
    public function updateUsingTagId(int $id, array $data): bool;
    public function updateUser(string $id, array $data): bool;
    public function loadUsers(): array;
    public function loadDataByDate(string $date_from, string $date_to): array;
    public function loadLogActivitiesByDate(string $date_from, string $date_to): array;
    public function showUserInputSectionsDialogID(int $section_id): object;
    public function loadUserSectionFaqs(int $section_id): array;
    public function loadDialogs(): array;
    public function showUserSectionRobotResponse(int $section_id): object | int;
    public function loadTags(): array;
    public function loadEmailAddresses(): array;
    public function loadTagsPerSection(int $section_id): array;
    public function loadSectionEmailAddresses(int $section_id): array;
    public function loadDeletedTagsPerSection(int $section_id, string $context_filter, string $employee_id): array;
    public function showEmployeeUserAuthentication(string $employee_id, string $session_token): object;
    public function showUser(string $employee_id): array;
    public function updateTagForRecovery(int $id, array $data): bool;
    public function loadTagsPerDateRange(string $date_from, string $date_to): array;
    public function showTotalRatingsPerDateRange(string $date_from, string $date_to): float | null;
    public function showAuthorityModuleCategory(string $employee_id): array;
    public function showTag(int $id): array;
    public function loadEmployeesPerSection(string $section_code): object;
    public function showSysAuthorityModule(string $employee_id): array;
    public function deleteUser(string $employee_id): bool;
    public function loadActiveEmployeeSections(): array;
    public function showCountRatePerRating(int $rate): int;
    public function showCommentsPerRating(int $rate): array;
    public function loadFaqsPerSection(string $section_code): array;
    public function loadFaqsPerDateRangeAndSection(array $section_code_context_filters, string $date_from, string $date_to): array;
    public function loadRatingCommentsByDateRange(string $date_from, string $date_to): array;
    public function restoreTag(int $id): bool;
    public function restoreTagConnectedModel(int $id): bool;
    public function loadFaqFrecuencyPerMonth(string $date_from, string $date_to): array;
    public function deleteUserInputEmailSend(int $id): bool;
}
