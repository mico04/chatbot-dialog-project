<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;
use App\Http\Requests\UserRequest;
use App\Traits\ResponseTrait;
use App\Http\Controllers\EmployeeAuthorityModuleCategoryController;
use App\Http\Controllers\EmployeeSysAuthorityModuleController;
use App\Services\LogActivityService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    use ResponseTrait;

    protected $user_service;
    protected $employee_authority_module_category_controller;
    protected $employee_sys_authority_module_controller;
    protected $log_activity_service;
    protected $cache_employee_id;

    public function __construct(
        UserService $user_service,
        EmployeeAuthorityModuleCategoryController $employee_authority_module_category_controller,
        EmployeeSysAuthorityModuleController $employee_sys_authority_module_controller,
        LogActivityService $log_activity_service
    ){
        $this->user_service = $user_service;
        $this->employee_sys_authority_module_controller = $employee_sys_authority_module_controller;
        $this->employee_authority_module_category_controller = $employee_authority_module_category_controller;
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
            $result['data'] = $this->user_service->loadUsers();
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserRequest $user_request)
    {
        $result = $this->successResponse('Store Successfully');
        DB::beginTransaction();
        try {
            $data = [
                "employee_id" => $user_request['employee_id'],
                "section_id" => $user_request['section_id'],
            ];
            $this->user_service->storeUser($data);

            $this->employee_sys_authority_module_controller->showSysAuthorityModule($user_request['employee_id'], 'store');
             DB::commit();
        } catch (\Exception $e) {
             DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($user_request, 'Store User', $result['status'], $result['message'], $this->cache_employee_id);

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
    public function update(UserRequest $user_request, string $id)
    {
        $result = $this->successResponse('Update Successfully');
        DB::beginTransaction();
        try {
            $data = [
                "section_id" => $user_request['section_id'],
            ];
            $this->user_service->updateUser($id, $data);
            DB::commit();
        } catch (\Exception $e) {
             DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($user_request, 'Update User', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $employee_id, Request $request)
    {
        $result = $this->successResponse('Delete Successfully');
        DB::beginTransaction();
        try {
            $this->user_service->deleteUser($employee_id);

            $this->employee_sys_authority_module_controller->showSysAuthorityModule($employee_id, 'delete');
             DB::commit();
        } catch (\Exception $e) {
             DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($request, 'Delete User', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

    public function updateUserIsAdmin(UserRequest $user_request){
        $result = $this->successResponse('Update Successfully');
        DB::beginTransaction();
        try {
            $id = $user_request['employee_id'];
            $data = [
                "is_admin" => $user_request['is_admin'],
            ];
            $this->user_service->updateUser($id, $data);
             DB::commit();
        } catch (\Exception $e) {
             DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($user_request, 'Update Admin Role', $result['status'], $result['message'], $this->cache_employee_id);
        return $result;
    }

}
