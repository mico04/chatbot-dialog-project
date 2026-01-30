<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\EmployeeAuthorityModuleCategoryService;
use App\Traits\ResponseTrait;

class EmployeeAuthorityModuleCategoryController extends Controller
{
    use ResponseTrait;

    protected $employee_authority_module_category_service;

    public function __construct(EmployeeAuthorityModuleCategoryService $employee_authority_module_category_service){
        $this->employee_authority_module_category_service = $employee_authority_module_category_service;
    }

    public function showAuthorityModuleCategory(string $employee_id, string $method): array{
        $result = $this->successResponse('Store Successfully');
        try {
            $authority_module = $this->employee_authority_module_category_service->showAuthorityModuleCategory($employee_id);
            $authority_module_status = $method === 'store' ? TRUE : FALSE;
            if(empty($authority_module)){
                $this->storeEmployeeAuthorityModuleCategory($employee_id);
            } else {
                $this->updateEmployeeAuthorityModuleCategory($authority_module);
            }
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

    private function storeEmployeeAuthorityModuleCategory(string $employee_id){
        $authority_module_data = [
            'userid' => $employee_id,
            'modulecategoryid' => 9,
            'createdby' => '112',
            'status' => 1,
            'datecreated' => now(),
            'remarks' => 'Chatbot Management',
        ];
        $this->employee_authority_module_category_service->storeEmployeeAuthorityModuleCategory($authority_module_data);
    }

    private function updateEmployeeAuthorityModuleCategory(array $authority_module){
        $data = [
            'status' => !$authority_module['status']
        ];
        $this->employee_authority_module_category_service->updateEmployeeAuthorityModuleCategory($authority_module[0]['id'], $data);
    }
}
