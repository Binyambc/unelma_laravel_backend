<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Generate a placeholder avatar URL based on name
     */
    private function avatarUrl(string $name): string
    {
        $encoded = urlencode($name);
        return "https://ui-avatars.com/api/?name={$encoded}&background=random&size=200";
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'Ava Stone', 'email' => 'ava.stone@example.com', 'password' => 'ava123'],
            ['name' => 'Liam Cross', 'email' => 'liam.cross@example.com', 'password' => 'liam123'],
            ['name' => 'Maya Rivers', 'email' => 'maya.rivers@example.com', 'password' => 'maya123'],
            ['name' => 'Noah Blaze', 'email' => 'noah.blaze@example.com', 'password' => 'noah123'],
            ['name' => 'Isla Hart', 'email' => 'isla.hart@example.com', 'password' => 'isla123'],
            ['name' => 'Ethan Vale', 'email' => 'ethan.vale@example.com', 'password' => 'ethan123'],
            ['name' => 'Sofia Crest', 'email' => 'sofia.crest@example.com', 'password' => 'sofia123'],
            ['name' => 'Leo Knight', 'email' => 'leo.knight@example.com', 'password' => 'leo123'],
            ['name' => 'Nora Frost', 'email' => 'nora.frost@example.com', 'password' => 'nora123'],
            ['name' => 'Owen Hale', 'email' => 'owen.hale@example.com', 'password' => 'owen123'],
            ['name' => 'Basu Pokharel', 'email' => 'basudevpokharelfin@gmail.com', 'password' => 'basu123'],
            ['name' => 'Elio Bais', 'email' => 'eliobais@gmail.com', 'password' => 'elio123'],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => bcrypt($userData['password']),
                    'is_admin' => true,
                    'profile_picture' => $this->avatarUrl($userData['name']),
                ]
            );
        }
    }
}
