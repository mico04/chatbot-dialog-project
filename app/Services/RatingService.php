<?php

namespace App\Services;

use App\Repositories\Contracts\RatingContract as RatingRepositoryContract;
use App\Services\Contracts\RatingServiceContract;

class RatingService implements RatingServiceContract{
    protected $rating_repository_contract;

    public function __construct(RatingRepositoryContract $rating_repository_contract){
        $this->rating_repository_contract = $rating_repository_contract;
    }

    public function storeRating(array $data): object {
        return $this->rating_repository_contract->store($data);
    }

    public function showTotalRatingsPerDateRange(string $date_from, string $date_to): float | null{
        return $this->rating_repository_contract->showTotalRatingsPerDateRange($date_from, $date_to);
    }

    public function showCountRatePerRating(int $rate): int{
        return $this->rating_repository_contract->showCountRatePerRating($rate);
    }

    public function showCommentsPerRating(int $rate): array{
        $comments = $this->rating_repository_contract->showCommentsPerRating($rate);
        $data_storage = [];

        foreach ($comments as $comment) {
            $data_storage[] = $comment['comment'];
        }

        return $data_storage;
    }

    public function loadRatingCommentsByDateRange(string $date_from, string $date_to): array{
        return $this->rating_repository_contract->loadRatingCommentsByDateRange($date_from, $date_to);
    }

    public function loadFaqFrecuencyPerMonth(string $date_from, string $date_to): array{
        $faq_frecuencies = $this->rating_repository_contract->loadFaqFrecuencyPerMonth($date_from, $date_to);
        $labels = [];
        $faq_count = [];
        $data_storage = [];

        foreach ($faq_frecuencies as $faq_frecuency) {
            $labels[] = $faq_frecuency['tag']['patterns']['pattern'] ?? '';
            $faq_count[] = $faq_frecuency['total'] ?? 0;
        }

        $data_storage = [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'FAQ Frequency',
                    'faq_count' => $faq_count,
                ]
            ]
        ];

        return $data_storage;
    }

    public function restoreRating(int $id): bool{
        return $this->rating_repository_contract->restoreTagConnectedModel($id);
    }
}
