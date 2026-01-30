<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\EmployeeMasterlistService;
use App\Traits\ResponseTrait;

class EmployeeMasterlistController extends Controller
{
    use ResponseTrait;

    protected $employee_masterlist_service;

    public function __construct(EmployeeMasterlistService $employee_masterlist_service){
        $this->employee_masterlist_service = $employee_masterlist_service;
    }

    public function loadEmployeesPerSection(string $section_code){
        $result = $this->successResponse('Store Successfully');
        try {
            $result['data'] = $this->employee_masterlist_service->loadEmployeesPerSection($section_code);
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }
}
