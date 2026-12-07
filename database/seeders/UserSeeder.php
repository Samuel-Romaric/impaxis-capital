<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $users = [
            [
                'name' => 'Admin',
                'firstname' => 'Admin',
                'email' => 'admin@impaxis-capital.com',
                'password' => Hash::make('password'),
                'avatar' => public_path() . 'dashboard/assets/images/default-avatar.jpeg',
            ],
            [
                'name' => 'Admin-2',
                'firstname' => 'Admin_2',
                'email' => 'admin@gmail.com',
                'is_blocked' => 1,
                'role' => 'admin',
                'password' => Hash::make('password'),
                'avatar' => public_path() . 'dashboard/assets/images/default-avatar.jpeg',
            ],
            [
                'name' => 'Admin-3',
                'firstname' => 'Admin_3',
                'email' => 'admin.toto@gmail.com',
                'is_blocked' => 1,
                'role' => 'user',
                'password' => Hash::make('password'),
                'avatar' => public_path() . 'dashboard/assets/images/default-avatar.jpeg',
            ],
        ];



        foreach ($users as $userData) {
            $avatar = $userData['avatar'];
            
            $user = User::create(collect($userData)->except(['avatar'])->toArray());

            if (is_file($avatar)) {
                $user->addMedia($avatar)
                    ->preservingOriginal()
                    ->toMediaCollection('avatar');
            }
        }
    }
}
