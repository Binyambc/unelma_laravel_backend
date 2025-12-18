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
                'user_id' => 1,
                'CV' => 'cv/arjun_sharma.pdf',
                'is_read' => false,
                'cover_text' => 'I enjoy building scalable applications and solving complex problems. I believe my experience with Laravel and React makes me a strong candidate for this role.',
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'name' => 'Arjun Sharma',
                'email' => 'arjun.sharma@example.com',
                'career_id' => 3,
                'user_id' => 1,
                'CV' => 'cv/arjun_sharma.pdf',
                'is_read' => true,
                'cover_text' => 'I am highly interested in this role as it aligns perfectly with my passion for backend development and system architecture.',
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name' => 'Maria Johansson',
                'email' => 'maria.johansson@example.com',
                'career_id' => 2,
                'user_id' => 2,
                'CV' => 'cv/maria_johansson.pdf',
                'is_read' => false,
                'cover_text' => 'Designing intuitive user experiences is what motivates me. I love turning complex ideas into clean and user-friendly interfaces.',
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(7),
            ],
            [
                'name' => 'Daniel Novak',
                'email' => 'daniel.novak@example.com',
                'career_id' => 1,
                'user_id' => 4,
                'CV' => 'cv/daniel_novak.pdf',
                'is_read' => true,
                'cover_text' => 'I have strong experience in full-stack development and enjoy working closely with cross-functional teams to deliver reliable solutions.',
                'created_at' => now()->subDays(10),
                'updated_at' => now()->subDays(9),
            ],
            [
                'name' => 'Sara Williams',
                'email' => 'sara.williams@example.com',
                'career_id' => 4,
                'user_id' => 6,
                'CV' => 'cv/sara_williams.pdf',
                'is_read' => false,
                'cover_text' => 'Cloud technologies excite me, and I am eager to contribute my skills in building secure and scalable infrastructure solutions.',
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name' => 'Ahmed Hassan',
                'email' => 'ahmed.hassan@example.com',
                'career_id' => 5,
                'user_id' => 7,
                'CV' => 'cv/ahmed_hassan.pdf',
                'is_read' => false,
                'cover_text' => 'Cybersecurity is not just a job for me, but a responsibility. I am committed to protecting systems and ensuring data integrity.',
                'created_at' => now()->subDays(6),
                'updated_at' => now()->subDays(6),
            ],
            [
                'name' => 'Ahmed Hassan',
                'email' => 'ahmed.hassan@example.com',
                'career_id' => 1,
                'user_id' => 7,
                'CV' => 'cv/ahmed_hassan.pdf',
                'is_read' => true,
                'cover_text' => 'This role would allow me to apply my technical knowledge while continuing to grow in secure software development practices.',
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(3),
            ],
            [
                'name' => 'Emily Chen',
                'email' => 'emily.chen@example.com',
                'career_id' => 2,
                'user_id' => 9,
                'CV' => 'cv/emily_chen.pdf',
                'is_read' => false,
                'cover_text' => 'I am passionate about crafting visually appealing and accessible designs that provide meaningful user experiences.',
                'created_at' => now()->subDays(1),
                'updated_at' => now()->subDays(1),
            ],
        ];

        Career_Apply::insert($careerApplications);
    }
}
