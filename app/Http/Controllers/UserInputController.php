<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\UserInputRequest;
use App\Services\UserInputService;
use App\Traits\ResponseTrait;

class UserInputController extends Controller
{
    use ResponseTrait;

    protected $user_input_service;

    public function __construct(UserInputService $user_input_service){
        $this->user_input_service = $user_input_service;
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
    public function store(UserInputRequest $user_input_request)
    {
        $result = $this->successResponse('Store Successfully');
        try {
            $data = [
                'user_input' => $user_input_request['user_input'],
                'created_by' => $user_input_request['created_by']
            ];
            $this->user_input_service->storeUserInput($data);
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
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
}
