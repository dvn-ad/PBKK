<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UsersSeeder extends Seeder
{
    public function run()
    {
        $password = password_hash('password123', PASSWORD_DEFAULT);

        $users = [
            [
                'role_id'   => 1,
                'name'      => 'Super Admin',
                'email'     => 'admin@tiketin.local',
                'password'  => $password,
                'phone'     => '081234567890',
                'status'    => 'active',
                'created_at'=> date('Y-m-d H:i:s'),
                'updated_at'=> date('Y-m-d H:i:s'),
            ],
            [
                'role_id'   => 2,
                'name'      => 'Organizer Demo',
                'email'     => 'organizer@tiketin.local',
                'password'  => $password,
                'phone'     => '081234567891',
                'status'    => 'active',
                'created_at'=> date('Y-m-d H:i:s'),
                'updated_at'=> date('Y-m-d H:i:s'),
            ],
            [
                'role_id'   => 3,
                'name'      => 'Ticket Officer',
                'email'     => 'officer@tiketin.local',
                'password'  => $password,
                'phone'     => '081234567892',
                'status'    => 'active',
                'created_at'=> date('Y-m-d H:i:s'),
                'updated_at'=> date('Y-m-d H:i:s'),
            ],
            [
                'role_id'   => 4,
                'name'      => 'Customer Demo',
                'email'     => 'customer@tiketin.local',
                'password'  => $password,
                'phone'     => '081234567893',
                'status'    => 'active',
                'created_at'=> date('Y-m-d H:i:s'),
                'updated_at'=> date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($users as $user) {
            $exists = $this->db->table('users')->where('email', $user['email'])->countAllResults();
            if (!$exists) {
                $this->db->table('users')->insert($user);
            }
        }
    }
}
