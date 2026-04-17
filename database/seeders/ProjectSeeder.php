<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'EduBot: Learning Analyzer',
                'description' => 'Sistem cerdas penentu gaya belajar anak berbasis metode VAK.',
                'tech_stack' => ['AI System'],
                'year' => 2026,
                'thumbnail' => 'https://placehold.co/600x400/f8fafc/2563eb?text=EduBot+Preview',
            ],
            [
                'title' => 'Nutri-AI System',
                'description' => 'Platform manajemen nutrisi dan kalori personal (PKM-KC).',
                'tech_stack' => ['Health Tech'],
                'year' => 2026,
                'thumbnail' => 'https://placehold.co/600x400/f8fafc/2563eb?text=Nutri-AI+Preview',
            ],
            [
                'title' => 'UMKM Visual Revamp',
                'description' => 'Redesain identitas digital untuk pemberdayaan ekonomi lokal.',
                'tech_stack' => ['Design'],
                'year' => 2025,
                'thumbnail' => 'https://placehold.co/600x400/f8fafc/2563eb?text=UMKM+Revamp+Preview',
            ]
        ];

        foreach ($projects as $project) {
            \App\Models\Project::create($project);
        }
    }
}
