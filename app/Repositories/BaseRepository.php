<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use App\Repositories\Contracts\BaseContract;

abstract class BaseRepository implements BaseContract
{
    protected $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function store(array $data): object{
        return $this->model->create($data);
    }

    public function load(): array{
        return $this->model->all()->toArray();
    }

    public function update(int $id, array $data): bool{
        return $this->model->findOrFail($id)->update($data);
    }

    public function delete(int $id): bool{
        return $this->model->destroy($id);
    }

    public function show(int $id): object{
        return $this->model->findOrFail($id);
    }

    public function updateUsingTagId(int $id, array $data): bool{
        return $this->model->where('tag_id', $id)->firstOrFail()->update($data);
    }

    public function updateUser(string $id, array $data): bool{
        return $this->model->where('employee_id', $id)->firstOrFail()->update($data);
    }

    public function loadUsers(): array{
        return $this->model->with('employee_masterlist', 'section')->get()->toArray();
    }

    public function loadDataByDate(string $date_from, string $date_to): array{
        return $this->model->whereBetween('created_at', [$date_from, $date_to])->get()->toArray();
    }

    public function loadLogActivitiesByDate(string $date_from, string $date_to): array{
        return $this->model->with('employee_masterlist')->whereBetween('created_at', [$date_from, $date_to])->orderBy('created_at', 'desc')->get()->toArray();
    }

    public function showUserInputSectionsDialogID(int $section_id): object{
        return $this->model->where([['section_id', $section_id], ['parent_dialog_id', 1]])->firstOrFail();
    }

    public function loadUserSectionFaqs(int $id): array{
        return $this->model
        ->with('user_input.user_input_email_send_without_trashed', 'robot_response', 'parent_dialog')
        ->where('id', '>=', $id)
        ->get()
        ->toArray();
    }

    public function loadDialogs(): array{
        return $this->model
        ->with('user_input', 'robot_response', 'parent_dialog')
        ->get()
        ->toArray();
    }

    public function showUserSectionRobotResponse(int $section_id): object | int{
        return $this->model
        ->with('user_input', 'robot_response', 'parent_dialog')
        ->whereHas('robot_response')
        ->where('section_id', $section_id)
        ->firstOrFail();
    }

    public function loadTags(): array{
        return $this->model
        ->with('patterns', 'responses', 'user_input_email_send_without_trashed', 'user.section')
        ->get()
        ->toArray();
    }

    public function loadEmailAddresses(): array{
        return $this->model
        ->with('section', 'employer_section_email_address')
        ->get()
        ->toArray();
    }

    public function loadTagsPerSection(int $section_id): array{
        return $this->model
        ->with('patterns', 'responses', 'user_input_email_send_without_trashed', 'user.section')
        ->whereHas('user', function ($query) use ($section_id){
            $query->where('section_id', $section_id);
        })
        ->withTrashed()
        ->get()
        ->toArray();
    }

    public function loadSectionEmailAddresses(int $section_id): array{
        return $this->model
        ->with('section', 'employer_section_email_address')
        ->where('section_id', $section_id)
        ->get()
        ->toArray();
    }

    public function loadDeletedTagsPerSection(int $section_id, string $context_filter, string $employee_id): array{
        return $this->model
        ->with('patterns', 'responses', 'user_input_email_send', 'user.employee_masterlist')
        ->whereHas('user', function ($query) use ($section_id){
            $query->where('section_id', $section_id);
        })
        ->where([['context_filter', $context_filter], ['deleted_at', '!=', NULL], ['created_by', $employee_id]])
        ->withTrashed()
        ->get()
        ->toArray();
    }

    public function showEmployeeUserAuthentication(string $employee_id, string $session_token): object{
        return $this->model
        ->where([['username', $employee_id], ['sessiontokencode', $session_token]])
        ->get();
    }

    public function showUser(string $employee_id): array{
        return $this->model
        ->with('employee_masterlist', 'section')
        ->where('employee_id', $employee_id)
        ->get()
        ->toArray();
    }

    public function updateTagForRecovery(int $id, array $data): bool{
        return $this->model->withTrashed()->findOrFail($id)->update($data);
    }

    public function loadTagsPerDateRange(string $date_from, string $date_to): array{
        return $this->model->whereBetween('created_at', [$date_from, $date_to])->get()->toArray();
    }

    public function showTotalRatingsPerDateRange(string $date_from, string $date_to): float | null{
        return $this->model->whereBetween('created_at', [$date_from, $date_to])->avg('rate');
    }

    public function showAuthorityModuleCategory(string $employee_id): array{
        return $this->model
        ->where([['userid', $employee_id], ['modulecategoryid', 9]])
        ->get()
        ->toArray();
    }

    public function showTag(int $id): array{
        return $this->model
        ->where([['id', $id]])
        ->with('patterns', 'responses', 'user_input_email_send_without_trashed.email_send_email_address.employer_section_email_address')
        ->firstOrFail()
        ->toArray();
    }

    public function loadEmployeesPerSection(string $section_code): object{
        return $this->model
        ->where([['section_code', $section_code], ['emp_system_status', 'ACTIVE']])
        ->get();
    }

    public function showSysAuthorityModule(string $employee_id): array{
        return $this->model
        ->where([['userid', $employee_id], ['modulecategoryid', 7], ['moduleid', 803]])
        ->get()
        ->toArray();
    }

    public function deleteUser(string $employee_id): bool{
        return $this->model
        ->where('employee_id', $employee_id)
        ->firstOrFail()
        ->delete();
    }

    public function loadActiveEmployeeSections(): array{
        return $this->model
        ->where('status', 1)
        ->orderBy('section_code', 'asc')
        ->get()
        ->toArray();
    }

    public function showCountRatePerRating(int $rate): int{
        return $this->model
        ->where('rate', $rate)
        ->count();
    }

    public function showCommentsPerRating(int $rate): array{
        return $this->model
        ->where([['rate', $rate], ['comment', '!=', NULL]])
        ->orderBy('created_at', 'DESC')
        ->distinct()
        ->get(['comment', 'created_at'])
        ->unique('comment')
        ->slice(0, 5)
        ->toArray();
    }

    public function loadFaqsPerSection(string $section_code): array{
        return $this->model
        ->with('patterns', 'responses', 'user_input_email_send_without_trashed', 'user.section')
        ->where('context_filter', "{$section_code}_faq_context")
        ->get()
        ->toArray();
    }

    public function loadFaqsPerDateRangeAndSection(array $section_code_context_filters, string $date_from, string $date_to): array{
        return $this->model->whereBetween('created_at', [$date_from, $date_to])
        ->whereIn('context_filter', $section_code_context_filters)
        ->get()
        ->toArray();
    }

     public function loadRatingCommentsByDateRange(string $date_from, string $date_to): array{
        return $this->model->whereBetween('created_at', [$date_from, $date_to])
        ->whereNotNull('comment')
        ->get()
        ->toArray();
    }

    public function restoreTag(int $id): bool{
        return $this->model->withTrashed()->findOrFail($id)->restore();
    }

    public function restoreTagConnectedModel(int $id): bool{
        return $this->model->withTrashed()
        ->where([['tag_id', $id]])
        ->restore();
    }

    public function loadFaqFrecuencyPerMonth(string $date_from, string $date_to): array{
        return $this->model
        ->with('tag.patterns')
        ->whereBetween('created_at', [$date_from, $date_to])
        ->selectRaw('count(*) as total, tag_id')
        ->groupBy('tag_id')
        ->get()
        ->toArray();
    }

    public function deleteUserInputEmailSend(int $id): bool{
        return $this->model
        ->where([['tag_id', $id]])
        ->firstOrFail()
        ->delete();
    }

}
