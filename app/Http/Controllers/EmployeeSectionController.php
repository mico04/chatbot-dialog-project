<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\EmployeeSectionService;
use App\Traits\ResponseTrait;

class EmployeeSectionController extends Controller
{
    use ResponseTrait;

    protected $employee_section_service;

    public function __construct(EmployeeSectionService $employee_section_service){
        $this->employee_section_service = $employee_section_service;
    }

    public function loadActiveEmployeeSections(){
        $result = $this->successResponse('Load Successfully');
        try {
            $result['data'] = $this->employee_section_service->loadActiveEmployeeSections();
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }
}
