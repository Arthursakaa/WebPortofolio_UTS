<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $skills = [
            ['name' => 'Laravel', 'category' => 'Backend', 'icon' => 'fab fa-laravel'],
            ['name' => 'PHP', 'category' => 'Backend', 'icon' => 'fab fa-php'],
            ['name' => 'Python', 'category' => 'AI/Machine Learning', 'icon' => 'fab fa-python'],
            ['name' => 'MySQL', 'category' => 'Database', 'icon' => 'fas fa-database'],
            ['name' => 'React.js', 'category' => 'Frontend', 'icon' => 'fab fa-react'],
            ['name' => 'C Language', 'category' => 'Backend', 'icon' => 'fas fa-c'],
            ['name' => 'JavaScript', 'category' => 'Frontend', 'icon' => 'fab fa-js'],
            ['name' => 'Git & GitHub', 'category' => 'Tools', 'icon' => 'fab fa-github'],
            ['name' => 'REST API', 'category' => 'Backend', 'icon' => 'fas fa-server'],
            ['name' => 'UI/UX Design', 'category' => 'Frontend', 'icon' => 'fas fa-paint-brush'],
        ];

        foreach ($skills as $skill) {
            \App\Models\Skill::create($skill);
        }
    }
}
