<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\UserInputEmailSendRequest;
use App\Services\UserInputEmailSendService;
use App\Traits\ResponseTrait;
use App\Services\LogActivityService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UserInputEmailSendController extends Controller
{
    use ResponseTrait;

    protected $email_send_service;
    protected $log_activity_service;
    protected $cache_employee_id;

    public function __construct(
        UserInputEmailSendService $email_send_service,
        LogActivityService $log_activity_service
    ){
        $this->email_send_service = $email_send_service;
        $this->log_activity_service = $log_activity_service;
        $this->cache_employee_id = Cache::get(request()->ip() . "_" . request()->bearerToken());
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserInputEmailSendRequest $email_send_request)
    {
        $result = $this->successResponse('Store Successfully');
        DB::beginTransaction();
        try {
            $data = [
                'tag_id' => $email_send_request['tag_id'],
                'email_address_id' => $email_send_request['email_address_id'],
                'required_input_label' => $email_send_request['required_input_label'],
            ];
            $this->email_send_service->storeUserInputEmailSend($data);
            DB::commit();

        } catch (\Exception $e) {
             DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($email_send_request, 'Store User Input Email Send', $result['status'], $result['message'], $this->cache_employee_id);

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
    public function update(UserInputEmailSendRequest $email_send_request, int $id)
    {
        $result = $this->successResponse('Update Successfully');
        DB::beginTransaction();
        try {
            $data = [
                'email_address_id' => $email_send_request['email_address_id'],
                'required_input_label' => $email_send_request['required_input_label'],
            ];
            $this->email_send_service->updateUserInputEmailSendUsingTagId($id, $data);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($email_send_request, 'Update Admin Role', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $result = $this->successResponse('Delete Successfully');
        DB::beginTransaction();
        try {
            $this->email_send_service->deleteUserInputEmailSend($id);
            DB::commit();
        } catch (\Exception $e) {
             DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi(request(), 'Delete User Input Email', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }
}
