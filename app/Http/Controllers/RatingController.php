<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RatingRequest;
use App\Services\RatingService;
use App\Traits\ResponseTrait;
use App\Services\LogActivityService;
use Illuminate\Support\Facades\DB;

class RatingController extends Controller
{
    use ResponseTrait;

    protected $rating_service;
    protected $log_activity_service;
    protected $cache_employee_id;

    public function __construct(
        RatingService $rating_service,
        LogActivityService $log_activity_service
    ){
        $this->rating_service = $rating_service;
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
    public function store(RatingRequest $rating_request)
    {
        $result = $this->successResponse('Store Successfully');
        DB::beginTransaction();
        try {
            $data = [
                'tag_id' => $rating_request['tag_id'],
                'rate' => $rating_request['rate'],
                'comment' => $rating_request['comment']
            ];
            $this->rating_service->storeRating($data);
             DB::commit();
        } catch (\Exception $e) {
             DB::rollBack();
            $result = $this->errorResponse($e);
        }
        $this->log_activity_service->storeLogActivityPerApi($rating_request, 'Store Rating', $result['status'], $result['message'], 'Guest User');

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
