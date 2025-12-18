<?php

namespace Database\Seeders;

use App\Models\Career_Apply;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CareerApplySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $careerApplications = [
            [
                'name' => 'Arjun Sharma',
                'email' => 'arjun.sharma@example.com',
                'career_id' => 1,
                'CV' => 'cv/arjun_sharma.pdf',
                'is_read' => false,
                'cover_text' => 'cv/arjun_sharma.pdf',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'name' => 'Arjun Sharma',
                'email' => 'arjun.sharma@example.com',
                'career_id' => 3,
                'CV' => 'cv/arjun_sharma.pdf',
                'is_read' => true,
                'cover_text' => 'cv/arjun_sharma.pdf',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name' => 'Maria Johansson',
                'email' => 'maria.johansson@example.com',
                'career_id' => 2,
                'CV' => 'cv/maria_johansson.pdf',
                'is_read' => false,
                'cover_text' => 'cv/arjun_sharma.pdf',
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(7),
            ],
            [
                'name' => 'Daniel Novak',
                'email' => 'daniel.novak@example.com',
                'career_id' => 1,
                'CV' => 'cv/daniel_novak.pdf',
                'is_read' => true,
                'cover_text' => 'cv/arjun_sharma.pdf',
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(9),
            ],
            [
                'name' => 'Sara Williams',
                'email' => 'sara.williams@example.com',
                'career_id' => 4,
                'CV' => 'cv/sara_williams.pdf',
                'is_read' => false,
                'cover_text' => 'cv/arjun_sharma.pdf',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name' => 'Ahmed Hassan',
                'email' => 'ahmed.hassan@example.com',
                'career_id' => 5,
                'CV' => 'cv/ahmed_hassan.pdf',
                'is_read' => false,
                'cover_text' => 'cv/arjun_sharma.pdf',
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(6),
            ],
            [
                'name' => 'Ahmed Hassan',
                'email' => 'ahmed.hassan@example.com',
                'career_id' => 1,
                'CV' => 'cv/ahmed_hassan.pdf',
                'is_read' => true,
                'cover_text' => "cv/arjun_sharma.pdf",
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(3),
            ],
            [
                'name' => 'Emily Chen',
                'email' => 'emily.chen@example.com',
                'career_id' => 2,
                'CV' => 'cv/emily_chen.pdf',
                'is_read' => false,
                'cover_text' => 'cv/arjun_sharma.pdf',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
        ];

        Career_Apply::insert($careerApplications);
    }
}
