<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\LogActivityRequest;
use App\Http\Requests\DateRangeRequest;
use App\Services\LogActivityService;
use App\Traits\ResponseTrait;

class LogActivityController extends Controller
{
    use ResponseTrait;

    protected $log_activity_service;

    public function __construct(LogActivityService $log_activity_service){
        $this->log_activity_service = $log_activity_service;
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
    public function store(LogActivityRequest $log_activity_request)
    {
        $result = $this->successResponse('Store Successfully');
        try {
            $data = [
                'subject' => $log_activity_request['subject'],
                'status' => $log_activity_request['status'],
                'url' => $log_activity_request->url(),
                'method' => $log_activity_request->method(),
                'ip' => $log_activity_request->ip(),
                'agent' => $log_activity_request->header('User-Agent'),
                'employee_id' => $log_activity_request['employee_id'],
            ];
            $this->log_activity_service->storeLogActivity($data);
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

    public function loadLogActivitiesByDate(DateRangeRequest $date_range_request){
        $result = $this->successResponse('Store Successfully');
        try {
            $result['data'] = $this->log_activity_service->loadLogActivitiesByDate($date_range_request['date_from'], $date_range_request['date_to']);
        } catch (\Exception $e){
            $result = $this->errorResponse($e);
        }
        // $this->log_activity_service->storeLogActivityPerApi($date_range_request, 'Load Log Activities', $result['status'], $result['message'], $date_range_request['employee_id_log']);

        return $result;
    }
}
