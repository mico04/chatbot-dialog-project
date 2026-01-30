<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\EmployeeSysAuthorityModuleService;
use App\Traits\ResponseTrait;

class EmployeeSysAuthorityModuleController extends Controller
{
    use ResponseTrait;

    protected $employee_sys_authority_module_service;

    public function __construct(EmployeeSysAuthorityModuleService $employee_sys_authority_module_service){
        $this->employee_sys_authority_module_service = $employee_sys_authority_module_service;
    }

    public function showSysAuthorityModule(string $employee_id, string $method){
         $result = $this->successResponse('Show Successfully');
        try {
            $authority_module = $this->employee_sys_authority_module_service->showSysAuthorityModule($employee_id);
            $authority_module_status = $method === 'store' ? TRUE : FALSE;
            if(empty($authority_module)){
                $this->storeSysAuthorityModule($employee_id, $authority_module_status);
            } else {
                $this->updateSysAuthorityModule($authority_module, $authority_module_status);
            }
        } catch (\Exception $e) {
            $result = $this->errorResponse($e);
        }
        return $result;
    }

     private function storeSysAuthorityModule(string $employee_id, bool $authority_module_status){
        $sys_authority_module_data = [
            'userid' => $employee_id,
            'modulecategoryid' => 7,
            'createdby_userid' => '210392',
            'statid' => $authority_module_status,
            'moduleid' => 803,
            'datecreated' => now(),
            'remarks' => 'Chatbot Management',
        ];
        $this->employee_sys_authority_module_service->storeEmployeeSysAuthorityModule($sys_authority_module_data);
    }

    private function updateSysAuthorityModule(array $authority_module, bool $authority_module_status){
        $data = [
            'statid' => $authority_module_status
        ];
        $this->employee_sys_authority_module_service->updateSysAuthorityModule($authority_module[0]['id'], $data);
    }
}
