<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $projects = [
            ['J182', 'Jasa-Jasa Perawatan Fasilitas Produksi Terintegrasi DOBU', 'Balikpapan', 'PHKT'],
            ['J188', 'Construction and Infrastructures Maintenance Services for South Area (CIMS South PHKT)', 'Balikpapan', 'PHKT & PEP'],
            ['J189', 'Electrical and Instrumentation Services', 'Balikpapan', 'PHKT'],
            ['J191', 'Provision of Civil and Structure Maintenance Services', 'Balikpapan', 'ENI'],
            ['J192', 'Jasa Instalasi dan Konstruksi Project Area PT Pertamina Hulu Sanga Sanga', 'Sanga-Sanga', 'PHSS'],
            ['J194', 'Bunyu dan Tarakan Well Connection Call Out Services Contract', 'Bunyu & Tarakan', 'PEP'],
            ['J195', 'Tarakan Blanket Construction Services', 'Tarakan', 'MEDCO'],
            ['J196', 'Major Construction OPLL Fase 2 Paket II', 'Sanga-Sanga', 'PHSS'],
            ['J198', 'Sand Monitoring Services', 'Balikpapan', 'PHM'],
            ['J199', 'Provision of Modification and Improvement For Facilities Support Services', 'Balikpapan', 'ENI'],
            ['J201', 'Jasa Rejuvinasi 10 Platform PHE OSES', 'Jakarta', 'PDC'],
            ['J202', 'Facility Operation and Maintenance Services Support Services (FOSS)', 'Balikpapan', 'ENI'],
            ['J203', 'Jasa Repainting Struktur Baja di Area Pabrik PT Pupuk Kalimantan Timur', 'Bontang', 'PKT'],
        ];

        foreach ($projects as [$code, $name, $location, $owner]) {
            Project::create([
                'code' => $code,
                'name' => $name,
                'location' => $location,
                'owner' => $owner,
                'is_active' => true,
            ]);
        }

        // Existing projects
        Project::create([
            'code' => 'BTU-BPN',
            'name' => 'Bukaka Balikpapan Branch - Office',
            'location' => 'Balikpapan',
            'owner' => 'Bukaka',
            'is_active' => true,
        ]);
    }
}