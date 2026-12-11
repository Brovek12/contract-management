<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            // ============================
            // Admin
            // ============================
            [
                'name'            => 'Super Admin',
                'email'           => 'admin@example.com',
                'phone'           => '08123456789',
                'username'        => 'admin',
                'password'        => Hash::make('bukakaMaju12?'),
                'employee_number' => 'SUPER-001',
                'role'            => 'Admin',
            ],

            [
                'name'            => 'Alfian Nur Effendi',
                'email'           => 'alfian.nur@btubpn.com',
                'phone'           => '087823279088',
                'username'        => '70780',
                'employee_number' => 'BB0226080780',
                'password'        => Hash::make('050699'),
                'role'            => 'HRD',
                'no_ktp'          => '6471054506990004',
                'tanggal_lahir'   => '1999-06-05',
                'projects_id'     => '2',
            ],
          



            [
                'name'            => 'Tantri Ayu Relatami',
                'email'           => 'tantri@btubpn.com',
                'phone'           => '082148597846',
                'username'        => '70599',
                'employee_number' => 'BB0226030599',
                'password'        => Hash::make('291285'),
                'role'            => 'HRD',
                'tanggal_lahir'   => '1985-12-29',
                'no_ktp'          => '6471052912850003',
                'projects_id'     => '2',
            ],
            [
                'name'            => 'Ismi Titis Anasya',
                'email'           => 'anasya@btubpn.com',
                'phone'           => '082151577893',
                'username'        => '70664',
                'employee_number' => 'BB0226030664',
                'password'        => Hash::make('190193'),
                'role'            => 'HRD_Head',
                'tanggal_lahir'   => '1993-01-19',
                 'no_ktp'          => '6471055901930006',
                'projects_id'     => '2',
            ],
            [
                'name'            => 'Muslimin Sanafi',
                'email'           => 'muslimin@btubpn.com',
                'phone'           => '081349474738',
                'username'        => '1649',
                'employee_number' => '1649',
                'password'        => Hash::make('070266'),
                'role'            => 'General_Manager',
                'tanggal_lahir'   => '1966-02-07',
                'no_ktp'          => '6471050702660001',
                'projects_id'     => '2',
            ],

          
        ];

        foreach ($users as $userData) {
            $user = User::create([
                'name'            => $userData['name'],
                'email'           => $userData['email'],
                'phone'           => $userData['phone'],
                'username'        => $userData['username'],
                'password'        => $userData['password'],
                'projects_id'     => $userData['projects_id'] ?? null,
                'employee_number' => $userData['employee_number'] ?? null,
                'no_ktp'          => $userData['no_ktp'] ?? null,
                'tanggal_lahir'   => $userData['tanggal_lahir'] ?? null,
            ]);

            $user->assignRole($userData['role']);
        }
    }
}