<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\DateRangeRequest;
use App\Services\TagService;
use App\Services\RatingService;
use App\Services\SectionService;
use App\Traits\ResponseTrait;
use App\Services\UserService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    use ResponseTrait;
    protected $tag_service;
    protected $rating_service;
    protected $section_service;
    protected $user_service;

    public function __construct(
        TagService $tag_service,
        RatingService $rating_service,
        SectionService $section_service,
        UserService $user_service
    ){
        $this->tag_service = $tag_service;
        $this->rating_service = $rating_service;
        $this->section_service = $section_service;
        $this->user_service = $user_service;
    }

    public function showDashboard(){
        $result = $this->successResponse('Load Successfullyy');
        try {
            $current_date = Carbon::now();

            $show_faqs_count_per_section_graph = $this->showFaqsCountPerSectionGraph();

            $date_from = $current_date->copy()->startOfMonth()->format('Y-m-d H:i:s');
            $date_to = $current_date->copy()->endOfMonth()->format('Y-m-d H:i:s');

            $total_ratings = $this->rating_service->showTotalRatingsPerDateRange($date_from, $date_to);

            $result['data'] = [
                'total_tags' => count($this->tag_service->loadFaqsPerDateRangeAndSection($show_faqs_count_per_section_graph['section_code_context_filters'], $date_from, $date_to)),
                'total_ratings' => round($total_ratings, 2) ?? 0,
                'rates_and_comments' => $this->showRateAndComments(),
                'graph_data' => $this->rating_service->loadFaqFrecuencyPerMonth($date_from, $date_to),
                'total_users' => count($this->user_service->loadUsers()),
                'total_comments' => count($this->rating_service->loadRatingCommentsByDateRange($date_from, $date_to)),
            ];
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    private function showRateAndComments(): array{
        $data_storage = [];

        for ($rate=0; $rate <= 4; $rate++) {
            $data_storage[] = [
                'rate' => $rate + 1,
                'rate_count' => $this->rating_service->showCountRatePerRating($rate + 1),
                'recentComments' => $this->rating_service->showCommentsPerRating($rate + 1),
            ];
        }

        return $data_storage;
    }

    private function showFaqsCountPerSectionGraph(): array{
        $data_storage = [];
        $faq_count = [];
        $section_code_context_filter = [];

        $sections = $this->section_service->loadSections();
        foreach ($sections as $section) {
            $data_storage['graph_data']['labels'][] = $section['section_code'];
            $section_code_formatted = str_replace(" ", "_", preg_replace('/[^a-zA-Z0-9_ %\[\]\.\(\)%&-]/s', ' ', strtolower($section['section_code'])));
            $faq_count[] = count($this->tag_service->loadFaqsPerSection($section_code_formatted));

            $section_code_context_filter[] = "{$section_code_formatted}_faq_context";
        }

        $data_storage['graph_data']['datasets'] = [
            [
                'label' => 'FAQ Frequency',
                'faq_count' => $faq_count,
            ]
        ];

        $data_storage['section_code_context_filters'] = $section_code_context_filter;

        return $data_storage;
    }
}
