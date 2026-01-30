<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use App\Services\SectionService;

class SectionSeeder extends Seeder
{
    protected $section_service;

    public function __construct(SectionService $section_service){
        $this->section_service = $section_service;
    }
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->section_service->storeSection([
            'section_name' => 'sample',
            'section_code' => 'sample'
        ]);
    }
}
