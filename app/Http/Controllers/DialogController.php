<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\DialogRequest;
use App\Services\DialogService;
use App\Traits\ResponseTrait;

class DialogController extends Controller
{
    use ResponseTrait;

    protected $dialog_service;

    public function __construct(DialogService $dialog_service){
        $this->dialog_service = $dialog_service;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $result = $this->successResponse('Load Successfully');
        try {
            $result['data'] = $this->dialog_service->loadDialogs();
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DialogRequest $dialog_request)
    {
        $result = $this->successResponse('Store Successfully');
        try {
            $data = [
                'user_input_id' => $dialog_request['user_input_id'],
                'robot_response_id' => $dialog_request['robot_response_id'],
                'parent_dialog_id' => $dialog_request['parent_dialog_id'],
                'section_id' => $dialog_request['section_id'],
            ];
            $this->dialog_service->storeDialog($data);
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

    public function showUserInputSectionsDialogID(int $section_id){
        $result = $this->successResponse('Show Successfully');
        try {
            $result['data'] = $this->dialog_service->showUserInputSectionsDialogID($section_id);
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    public function loadUserSectionFaqs(Request $request){
        $result = $this->successResponse('Load Successfully');
        try {
            $result['data'] = $this->dialog_service->loadUserSectionFaqs($request['section_id']);
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }
}
