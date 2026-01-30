<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EmployeeMasterlistResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
         return [
                'emp_pms_id' => $this->emp_pms_id,
                'full_name' => "{$this->emp_first_name} {$this->emp_last_name}",
                'emp_photo' => $this->emp_photo,
                'emp_system_status'=> $this->emp_photo,
                'position'=> $this->position,
                'section'=> $this->section,
                'section_code'=> $this->section_code,
                'cost_code'=> $this->cost_code,
                'employment_type'=> $this->employment_type,
                'manpower_type'=> $this->manpower_type,
                'sh_destination'=> $this->sh_destination,
                'schedule'=> $this->schedule,
            ];
    }
}
