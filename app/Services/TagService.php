<?php

namespace App\Services;

use App\Repositories\Contracts\TagContract as TagRepositoryContract;
use App\Services\Contracts\TagServiceContract;
use App\Services\SectionService;

class TagService implements TagServiceContract{
    protected $tag_repository_contract;
    protected $section_service;

    public function __construct(TagRepositoryContract $tag_repository_contract, SectionService $section_service){
        $this->tag_repository_contract = $tag_repository_contract;
        $this->section_service = $section_service;
    }

    public function storeTag(array $data): object {
        return $this->tag_repository_contract->store($data);
    }

    public function loadTags(): array{
        $data_storage = [];
        $tags = $this->tag_repository_contract->loadTags();
        foreach ($tags as $tag) {
            $data_storage[] = [
                'id' => $tag['id'],
                'tag' => $tag['tag'],
                'patterns' => [$tag['patterns']['pattern']],
                'responses' => [$tag['responses']['response']],
                'context_set' => $tag['end_robot_response'] ? "end_context" :$tag['context_set'],
                'context_filter' => $tag['context_filter'],
                'end_robot_response' => $tag['end_robot_response'],
                'user_input_email_sends' => $tag['user_input_email_send_without_trashed'],
            ];
        }
        return $data_storage;
    }

    public function loadFaqs(): array{
        $data_storage = [];
        $tree_tags = [];

        $tags = $this->tag_repository_contract->loadTags();
        foreach ($tags as $tag) {
            $data_storage[] = [
                'tag_id' => $tag['id'],
                'tag' => $tag['tag'],
                'patterns' => [$tag['patterns']['pattern']],
                'label' => $tag['patterns']['pattern'],
                'icon' => 'pi pi-user',
                'responses' => [$tag['responses']['response']],
                'robot_response' => $tag['responses']['response'],
                'context_set' => $tag['end_robot_response'] ? "end_context" : $tag['context_set'],
                'context_filter' => $tag['context_filter'],
                'end_robot_response' => $tag['end_robot_response'],
                'user_input_email_sends' => $tag['user_input_email_send_without_trashed'],
            ];
        }


        $sections = $this->section_service->loadSections();

        foreach ($sections as $section) {
            $section_code = str_replace(" ", "_", preg_replace('/[^a-zA-Z0-9_ %\[\]\.\(\)%&-]/s', ' ', strtolower($section['section_code'])));
            $tree_tags = array_merge($tree_tags, $this->buildTreeTags($data_storage, "{$section_code}_faq_context"));
        }
        return $tree_tags;
    }

    public function loadTagsPerSection(int $section_id): array{
        $manipulated_tags = [];
        $tags = $this->tag_repository_contract->loadTagsPerSection($section_id);
        $section = $this->section_service->showSection($section_id);
        $section_code = str_replace(" ", "_", preg_replace('/[^a-zA-Z0-9_ %\[\]\.\(\)%&-]/s', ' ', strtolower($section['section_code'])));
        foreach ($tags as $tag) {
            if($tag['deleted_at'] === NULL){
                $manipulated_tags[] = [
                    'tag_id' => $tag['id'],
                    'tag' => $tag['tag'],
                    'patterns' => [$tag['patterns']['pattern']],
                    'label' => $tag['patterns']['pattern'],
                    'icon' => 'pi pi-user',
                    'responses' => [$tag['responses']['response']],
                    'robot_response' => $tag['responses']['response'],
                    'context_set' => $tag['end_robot_response'] ? "end_context" : $tag['context_set'],
                    'context_filter' => $tag['context_filter'],
                    'end_robot_response' => $tag['end_robot_response'],
                    'user_input_email_sends' => $tag['user_input_email_send_without_trashed'],
                    'created_by' => $tag['created_by'],
                ];
            }
        }

        // Manipulate the tags to create a tree structure
        $tree_tags = $this->buildTreeTags($manipulated_tags, "{$section_code}_faq_context");
        return $tree_tags;
    }

    public function showTagDialogTree(int $section_id, int $tag_id): array{
        $tag_per_section_dialog_tree = $this->loadTagsPerSection($section_id);
        return $this->desiredTag($tag_per_section_dialog_tree, $tag_id);
    }

    public function showFaqDialogTree(int $tag_id): array{
        $tags = $this->loadFaqs();
        return $this->desiredTag($tags, $tag_id);
    }

    private function desiredTag(array $tags, int $tag_id): array{
        $desiredTag = [];
        foreach ($tags as $tag) {
            if ($tag['tag_id'] === $tag_id) {
                $desiredTag = $tag;
                break;
            }
        }
        return $desiredTag;
    }

    // Manipulate the tags to create a tree structure
    public function buildTreeTags(array $elements, string $parent_filter) {
        $branch = [];

        foreach ($elements as $element) {
            if ($element['context_filter'] === $parent_filter){
                $childrens = $this->buildTreeTags($elements, $element['context_set']);
                if ($childrens) {
                    foreach ($childrens as $children) {
                        $element['user_response'][] = [
                            "text" => $children['label'],
                            "next_response" => $children
                        ];
                    }
                }
                $branch[] = $element;
            }
        }

        return $branch;
    }

    public function updateTag(int $id, array $data): bool{
        return $this->tag_repository_contract->update($id, $data);
    }

    public function deleteTag(int $id): bool{
        return $this->tag_repository_contract->delete($id);
    }

    public function loadDeletedTagsPerSection(int $section_id, string $context_filter, string $employee_id): array{
        $tags = $this->tag_repository_contract->loadDeletedTagsPerSection($section_id, $context_filter, $employee_id);
        $data_storage = [];
        foreach ($tags as $tag) {
            $data_storage[] = [
                'id' => $tag['id'],
                'for_recovery' => $tag['for_recovery'],
                'pattern' => $tag['patterns']['pattern'],
                'response' => $tag['responses']['response'],
                'created_by' => $tag['created_by'],
                'full_name' => "{$tag['user']['employee_masterlist']['emp_first_name']} {$tag['user']['employee_masterlist']['emp_last_name']}",
                'deleted_at' => $tag['deleted_at'],
                'created_at' => $tag['created_at']
            ];
        }
        return $data_storage;
    }

    public function loadCountTagsPerSection(int $section_id): array{
        return $this->tag_repository_contract->loadTagsPerSection($section_id);
    }

    public function updateTagForRecovery(int $id, array $data): bool{
        return $this->tag_repository_contract->updateTagForRecovery($id, $data);
    }

    public function loadTagsPerDateRange(string $date_from, string $date_to): array{
        return $this->tag_repository_contract->loadTagsPerDateRange($date_from, $date_to);
    }

    public function showTag(int $id): array{
        return $this->tag_repository_contract->showTag($id);
    }

    public function loadFaqsPerSection(string $section_code): array{
        return $this->tag_repository_contract->loadFaqsPerSection($section_code);
    }

    public function loadFaqsPerDateRangeAndSection(array $section_code_context_filters, string $date_from, string $date_to): array{
        return $this->tag_repository_contract->loadFaqsPerDateRangeAndSection($section_code_context_filters, $date_from, $date_to);
    }

    public function showFaqTagIdSendEmail(string $context_filter): array{
        $tags = $this->loadTags();

        $tag_main_faq = $this->getMainFaqOfTagContextFilter($tags, $context_filter);

        return $tag_main_faq;
    }

    public function getMainFaqOfTagContextFilter(array $elements, string $parent_filter) {
        $branch = [];

        foreach ($elements as $element) {
            if ($element['context_set'] === $parent_filter){
                $childrens = $this->getMainFaqOfTagContextFilter($elements, $element['context_filter']);
                if ($childrens) {
                    $element = $childrens;
                }
                $branch = $element;
            }
        }

        return $branch;
    }

    public function restoreTag(int $id): bool{
        return $this->tag_repository_contract->restoreTag($id);
    }

}
