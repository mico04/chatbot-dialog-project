<?php

namespace App\Repositories\Contracts;

interface RatingContract{
    public function store(array $data): object;
    public function showTotalRatingsPerDateRange(string $date_from, string $date_to): float | null;
    public function showCountRatePerRating(int $rate): int;
    public function showCommentsPerRating(int $rate): array;
    public function loadRatingCommentsByDateRange(string $date_from, string $date_to): array;
    public function loadFaqFrecuencyPerMonth(string $date_from, string $date_to): array;
    public function restoreTagConnectedModel(int $id): bool;
}
