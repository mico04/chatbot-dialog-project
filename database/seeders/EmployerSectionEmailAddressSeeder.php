<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Services\EmployerSectionEmailAddressService;

class EmployerSectionEmailAddressSeeder extends Seeder
{
    protected $employer_section_email_address_service;

    public function __construct(EmployerSectionEmailAddressService $employer_section_email_address_service)
    {
        $this->employer_section_email_address_service = $employer_section_email_address_service;
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employer_section_email_addresses = [
            [
                "section_code" => 'SAMPLE',
                "employer_email_address" => 'SAMPLE'
            ],
        ];

        foreach ($employer_section_email_addresses as $employer_section_email_address) {
            $this->employer_section_email_address_service->storeEmployerSectionEmailAddress($employer_section_email_address);
        }
    }
}
