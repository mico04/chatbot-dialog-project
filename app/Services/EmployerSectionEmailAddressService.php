<?php

namespace App\Services;

use App\Repositories\Contracts\EmployerSectionEmailAddressContract as EmployerSectionEmailAddressRepositoryContract;
use App\Services\Contracts\EmployerSectionEmailAddressServiceContract;
use App\Services\SectionService;

class EmployerSectionEmailAddressService implements EmployerSectionEmailAddressServiceContract{

    protected $employer_section_email_address_repository_contract;
    protected $section_service;

    public function __construct(
        EmployerSectionEmailAddressRepositoryContract $employer_section_email_address_repository_contract,
        SectionService $section_service
    ){
        $this->employer_section_email_address_repository_contract = $employer_section_email_address_repository_contract;
        $this->section_service = $section_service;
    }

    public function storeEmployerSectionEmailAddress(array $data): object {
        return $this->employer_section_email_address_repository_contract->store($data);
    }

    public function updateEmployerSectionEmailAddress(int $id, array $data): bool {
        return $this->employer_section_email_address_repository_contract->update($id, $data);
    }

    public function loadEmployerSectionEmailAddress(): array{
        return $this->employer_section_email_address_repository_contract->load();
    }

     public function deleteEmployerSectionEmailAddress(int $id): bool{
        return $this->employer_section_email_address_repository_contract->delete($id);
     }

    public function loadRequiredEmployerSectionEmailAddressPerSection(): array{
        $employer_section_email_addresses = $this->employer_section_email_address_repository_contract->load();
        $sections = $this->section_service->loadSections();

        $data_storage = [];
        foreach ($sections as $section) {
            foreach ($employer_section_email_addresses as $employer_section_email_address) {
                if ($employer_section_email_address['section_code'] === $section['section_code']) {
                    $data_storage[$section['section_code']][] = [
                        'id' => $employer_section_email_address['id'],
                        'employer_email_address' => $employer_section_email_address['employer_email_address'],
                    ];
                }
            }
        }

        return $data_storage;
    }
}
