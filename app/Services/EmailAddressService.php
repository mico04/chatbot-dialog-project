<?php

namespace App\Services;

use App\Repositories\Contracts\EmailAddressContract as EmailAddressRepositoryContract;
use App\Services\Contracts\EmailAddressServiceContract;
use App\Http\Resources\SectionEmailAddressesResource;

class EmailAddressService implements EmailAddressServiceContract{
    protected $email_address_repository_contract;

    public function __construct(EmailAddressRepositoryContract $email_address_repository_contract){
        $this->email_address_repository_contract = $email_address_repository_contract;
    }

    public function storeEmailAddress(array $data): object {
        return $this->email_address_repository_contract->store($data);
    }

    public function loadEmailAddresses(): array{
        $data_storage = [];
        $email_addresses = $this->email_address_repository_contract->loadEmailAddresses();
        foreach ($email_addresses as $email_address) {
            $data_storage[] = [
                'id' => $email_address['id'],
                'section_id' => $email_address['section_id'],
                'employer_section_email_address_id' => $email_address['employer_section_email_address_id'],
                'email_address' => $email_address['employer_section_email_address']['employer_email_address'],
                'section_code' => $email_address['section']['section_code'],
                'section_name' => $email_address['section']['section_name']
            ];
        }
        return $data_storage;
    }

    public function updateEmailAddress(int $id, array $data): bool{
        return $this->email_address_repository_contract->update($id, $data);
    }

    public function deleteEmailAddress(int $id): bool{
        return $this->email_address_repository_contract->delete($id);
    }

    public function loadSectionEmailAddresses(int $section_id): array{
        return SectionEmailAddressesResource::collection($this->email_address_repository_contract->loadSectionEmailAddresses($section_id))->toArray(request());
        // return $this->email_address_repository_contract->loadSectionEmailAddresses($section_id);
    }

}
