<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SectionEmailAddressesResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
                'id' => $this['id'],
                'section_id' => $this['section_id'],
                'employer_section_email_address_id' => $this['employer_section_email_address_id'],
                'section_code'=> $this['section']['section_code'],
                'email_address' => $this['employer_section_email_address']['employer_email_address'],
            ];
    }
}
