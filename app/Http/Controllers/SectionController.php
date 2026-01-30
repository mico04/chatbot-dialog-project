<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\SectionRequest;
use App\Services\SectionService;
use App\Traits\ResponseTrait;
use App\Services\LogActivityService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SectionController extends Controller
{
    use ResponseTrait;

    protected $section_service;
    protected $log_activity_service;
    protected $cache_employee_id;
    protected $log_activity_data;

    public function __construct(
        SectionService $section_service,
        LogActivityService $log_activity_service
    ){
        $this->section_service = $section_service;
        $this->log_activity_service = $log_activity_service;
        $this->cache_employee_id = Cache::get(request()->ip() . "_" . request()->bearerToken());
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $result = $this->successResponse('Load Successfully');
        try {
            $result['data'] = $this->section_service->loadSections();
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(SectionRequest $section_request)
    {
        $result = $this->successResponse('Store Successfully');
        DB::beginTransaction();
        try {
            $data = [
                'section_name' => $section_request['section_name'],
                'section_code' => $section_request['section_code']
            ];
            $this->section_service->storeSection($data);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($section_request, 'Store Section', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id, Request $request)
    {
        $result = $this->successResponse('Show Successfully');
        try {
            $result['data'] = $this->section_service->showSection($id);
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        // $this->log_activity_service->storeLogActivityPerApi($request, 'Show Section', $result['status'], $result['message'], $request['employee_id_log']);
        return $result;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SectionRequest $section_request, int $id)
    {
        $result = $this->successResponse('Update Successfully');
        DB::beginTransaction();
        try {
            $data = [
                'section_name' => $section_request['section_name'],
                'section_code' => $section_request['section_code']
            ];
            $this->section_service->updateSection($id, $data);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($section_request, 'Update Section', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id, Request $request)
    {
        $result = $this->successResponse('Delete Successfully');
        DB::beginTransaction();
        try {
            $this->section_service->deleteSection($id);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($request, 'Delete Section', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }
}
