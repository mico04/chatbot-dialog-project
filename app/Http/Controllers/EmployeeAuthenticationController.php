<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\UserService;
use App\Traits\ResponseTrait;
use App\Services\EmployeeUserService;

class EmployeeAuthenticationController extends Controller
{
    use ResponseTrait;

    protected $user_service;
    protected $employee_user_service;

    public function __construct(UserService $user_service,
    EmployeeUserService $employee_user_service
    ){
        $this->user_service = $user_service;
        $this->employee_user_service = $employee_user_service;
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
    public function store(Request $request)
    {
        //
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
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function userAuthentication(Request $request){
        $result = $this->successResponse('User Authenticated');
        try {
            $employee_id = $request->employee_id;
            $user = $this->user_service->showUser($employee_id);
            $result['data'] = $user;
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }
}
