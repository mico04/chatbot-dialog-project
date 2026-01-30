<?php

namespace App\Services;

use App\Repositories\Contracts\SectionContract as SectionRepositoryContract;
use App\Services\Contracts\SectionServiceContract;

class SectionService implements SectionServiceContract{
    protected $section_repository_contract;

    public function __construct(SectionRepositoryContract $section_repository_contract){
        $this->section_repository_contract = $section_repository_contract;
    }

    public function storeSection(array $data): object {
        return $this->section_repository_contract->store($data);
    }

    public function loadSections(): array{
        $sections = $this->section_repository_contract->load();
        usort($sections, fn($a, $b) => $a['section_code'] <=> $b['section_code']);
        return $sections;
    }

    public function showSection(int $id): object {
        return $this->section_repository_contract->show($id);
    }

     public function deleteSection(int $id): bool{
        return $this->section_repository_contract->delete($id);
     }

      public function updateSection(int $id, array $data): bool{
        return $this->section_repository_contract->update($id, $data);
      }
}
