<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\EmployerSectionEmailAddressRequest;
use App\Services\EmployerSectionEmailAddressService;
use App\Traits\ResponseTrait;
use App\Services\LogActivityService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class EmployerSectionEmailAddressController extends Controller
{
    use ResponseTrait;
    /**
     * Display a listing of the resource.
     */
    protected $employer_section_email_address_service;
    protected $log_activity_service;
    protected $cache_employee_id;

     public function __construct(
        EmployerSectionEmailAddressService $employer_section_email_address_service,
        LogActivityService $log_activity_service
    ){
        $this->employer_section_email_address_service = $employer_section_email_address_service;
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
            $result['data'] = $this->employer_section_email_address_service->loadEmployerSectionEmailAddress();
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployerSectionEmailAddressRequest $employer_section_email_address_request)
    {
        $result = $this->successResponse('Store Successfully');
        DB::beginTransaction();
        try {
            $data = [
                'employer_email_address' => $employer_section_email_address_request['employer_email_address'],
                'section_code' => $employer_section_email_address_request['section_code']
            ];
            $this->employer_section_email_address_service->storeEmployerSectionEmailAddress($data);
            DB::commit();
        } catch (\Exception $e) {
             DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($employer_section_email_address_request, 'Store Employer Email Address', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EmployerSectionEmailAddressRequest $employer_section_email_address_request, int $id)
    {
        $result = $this->successResponse('Update Successfully');
        DB::beginTransaction();
        try {
            $data = [
                'employer_email_address' => $employer_section_email_address_request['employer_email_address'],
                'section_code' => $employer_section_email_address_request['section_code']
            ];
            $this->employer_section_email_address_service->updateEmployerSectionEmailAddress($id, $data);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($employer_section_email_address_request, 'Update Employer Email Address', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id, Request $request)
    {
        $result = $this->successResponse('Delete Successfully');
        DB::beginTransaction();
        try {
            $this->employer_section_email_address_service->deleteEmployerSectionEmailAddress($id);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($request, 'Delete Employer Email Address', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    public function loadRequiredEmployerSectionEmailAddressPerSection(){
        $result = $this->successResponse('Load Successfully');
        try {
            $result['data'] = $this->employer_section_email_address_service->loadRequiredEmployerSectionEmailAddressPerSection();
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }
}
