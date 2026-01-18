<?php

// database/seeders/SkillsSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SkillsSeeder extends Seeder
{
    public function run(): void
    {
        // Method 1: Combined approach - tech skills + soft skills
        $skills = array_merge(
            $this->getTechSkills(),
            $this->getDesignSkills(),
            $this->getMarketingSkills(),
            $this->getBusinessSkills(),
            $this->getSoftSkills()
        );

        DB::table('skills')->insert($skills);
        $this->command->info(count($skills) . ' skills seeded successfully!');
    }

    private function getTechSkills(): array
    {
        $techCategories = [
            'Programming Languages' => ['PHP', 'JavaScript', 'Python', 'Java', 'C#', 'Ruby', 'Go', 'Rust', 'Swift', 'Kotlin'],
            'Frontend' => ['Vue.js', 'React', 'Angular', 'Svelte', 'TypeScript', 'HTML5', 'CSS3', 'Sass', 'Tailwind CSS', 'Bootstrap'],
            'Backend' => ['Laravel', 'Node.js', 'Django', 'Spring Boot', 'Express.js', 'NestJS', 'FastAPI', 'Ruby on Rails'],
            'Mobile' => ['React Native', 'Flutter', 'iOS Development', 'Android Development', 'Xamarin'],
            'Database' => ['MySQL', 'PostgreSQL', 'MongoDB', 'Redis', 'Elasticsearch', 'SQLite', 'Cassandra'],
            'DevOps' => ['Docker', 'Kubernetes', 'AWS', 'Azure', 'GCP', 'CI/CD', 'Terraform', 'Ansible', 'Linux'],
            'Testing' => ['PHPUnit', 'Jest', 'Cypress', 'Selenium', 'Pytest', 'JUnit'],
        ];

        $skills = [];
        foreach ($techCategories as $category => $skillNames) {
            foreach ($skillNames as $name) {
                $skills[] = [
                    'name' => $name,
                    'slug' => \Illuminate\Support\Str::slug($name),
                    'category' => $category,
                    'type' => 'technical',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        return $skills;
    }

    private function getDesignSkills(): array
    {
        $designSkills = [
            'UI/UX Design', 'Figma', 'Adobe XD', 'Sketch', 'Adobe Photoshop', 'Adobe Illustrator',
            'Adobe After Effects', 'Prototyping', 'Wireframing', 'User Research', 'Design Systems',
            'Product Design', 'Graphic Design', 'Motion Graphics', '3D Modeling', 'Blender',
            'AutoCAD', 'Web Design', 'Mobile Design', 'Responsive Design', 'Typography',
        ];

        return array_map(function ($skill) {
            return [
                'name' => $skill,
                'slug' => \Illuminate\Support\Str::slug($skill),
                'category' => 'Design & Creative',
                'type' => 'technical',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }, $designSkills);
    }

    private function getMarketingSkills(): array
    {
        $marketingSkills = [
            'SEO', 'SEM', 'Google Ads', 'Facebook Ads', 'Content Marketing', 'Social Media Marketing',
            'Email Marketing', 'Marketing Strategy', 'Google Analytics', 'Conversion Optimization',
            'Affiliate Marketing', 'Influencer Marketing', 'Market Research', 'Brand Management',
            'Digital Marketing', 'PPC', 'Copywriting', 'Video Marketing', 'Podcast Marketing',
        ];

        return array_map(function ($skill) {
            return [
                'name' => $skill,
                'slug' => \Illuminate\Support\Str::slug($skill),
                'category' => 'Marketing',
                'type' => 'technical',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }, $marketingSkills);
    }

    private function getBusinessSkills(): array
    {
        $businessSkills = [
            'Project Management', 'Agile', 'Scrum', 'Kanban', 'Jira', 'Asana', 'Trello',
            'Business Analysis', 'Financial Analysis', 'Data Analysis', 'Risk Management',
            'Strategic Planning', 'Business Development', 'Sales', 'Negotiation',
            'Customer Service', 'Public Speaking', 'Presentation', 'Time Management',
        ];

        return array_map(function ($skill) {
            return [
                'name' => $skill,
                'slug' => \Illuminate\Support\Str::slug($skill),
                'category' => 'Business',
                'type' => 'soft',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }, $businessSkills);
    }

    private function getSoftSkills(): array
    {
        $softSkills = [
            'Communication', 'Teamwork', 'Problem Solving', 'Critical Thinking', 'Adaptability',
            'Creativity', 'Leadership', 'Attention to Detail', 'Work Ethic', 'Emotional Intelligence',
            'Conflict Resolution', 'Decision Making', 'Organization', 'Multitasking', 'Patience',
            'Networking', 'Mentoring', 'Coaching', 'Active Listening', 'Collaboration',
        ];

        return array_map(function ($skill) {
            return [
                'name' => $skill,
                'slug' => \Illuminate\Support\Str::slug($skill),
                'category' => 'Soft Skills',
                'type' => 'soft',
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }, $softSkills);
    }
}
