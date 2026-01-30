<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\EmailAddressRequest;
use App\Services\EmailAddressService;
use App\Traits\ResponseTrait;
use Illuminate\Support\Facades\File;
use App\Services\LogActivityService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class EmailAddressController extends Controller
{
    use ResponseTrait;
    /**
     * Display a listing of the resource.
     */
    protected $email_address_service;
    protected $log_activity_service;
    protected $cache_employee_id;

     public function __construct(
        EmailAddressService $email_address_service,
        LogActivityService $log_activity_service
    ){
        $this->email_address_service = $email_address_service;
        $this->log_activity_service = $log_activity_service;
        $this->cache_employee_id = Cache::get(request()->ip() . "_" . request()->bearerToken());
    }

    public function index()
    {
        $result = $this->successResponse('Load Successfully');
        try {
            $result['data'] = $this->email_address_service->loadEmailAddresses();
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmailAddressRequest $email_address_request)
    {
        $result = $this->successResponse('Store Successfully');
        DB::beginTransaction();
        try {
            $data = [
                'employer_section_email_address_id' => $email_address_request['employer_section_email_address_id'],
                "section_id" => $email_address_request['section_id']
            ];
            $this->email_address_service->storeEmailAddress($data);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($email_address_request, 'Store Email Address', $result['status'], $result['message'], $this->cache_employee_id);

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
    public function update(EmailAddressRequest $email_address_request, int $id)
    {
        $result = $this->successResponse('Update Successfully');
        DB::beginTransaction();
        try {
            $data = [
                "employer_section_email_address_id" => $email_address_request['employer_section_email_address_id'],
            ];
            $this->email_address_service->updateEmailAddress($id, $data);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($email_address_request, 'Update Email Address', $result['status'], $result['message'], $this->cache_employee_id);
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
            $this->email_address_service->deleteEmailAddress($id);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($request, 'Delete Email Address', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    public function loadRequiredEmailAddressesPerSection(){
        $result = $this->successResponse('Load Successfully');
        try {
            $email_addresses = json_decode(File::get(public_path('json/employer-group-email-addresses.json')), true);
            $result['data'] = $email_addresses;
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    public function loadSectionEmailAddresses(Request $request){
        $result = $this->successResponse('Load Successfully');
        try {
            $section_id = $request['section_id'];
            $result['data'] = $this->email_address_service->loadSectionEmailAddresses($section_id);
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }
}
