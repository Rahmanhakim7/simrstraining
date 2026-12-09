
<?php
defined('BASEPATH') or exit('No direct script access allowed');

class InitialUserSeeder
{
    public function run()
    {
        $CI = &get_instance();
        /** @var CI_DB_query_builder $db */
        $db = $CI->load->database('', TRUE);
        $users = [
            [
                'name'     => 'Administrator',
                'email'    => 'admin@simrs.local',
                'password' => 'Admin12345',
                'role'     => 'admin',
            ],
            [
                'name'     => 'Petugas Pendaftaran',
                'email'    => 'petugas@simrs.local',
                'password' => 'Petugas12345',
                'role'     => 'petugas',
            ],
            [
                'name'     => 'Dokter',
                'email'    => 'dokter@simrs.local',
                'password' => 'Dokter12345',
                'role'     => 'dokter',
            ],
        ];

        foreach ($users as $user) {
            $existingUser = $db
                ->where('email', $user['email'])
                ->get('users')
                ->row();

            if ($existingUser) {
                echo "Akun {$user['email']} sudah tersedia.<br>";
                continue;
            }

            $data = [
                'name'     => $user['name'],
                'email'    => $user['email'],
                'password' => password_hash(
                    $user['password'],
                    PASSWORD_DEFAULT
                ),
                'role'     => $user['role'],
                'status'   => TRUE,
            ];
            $db->insert('users', $data);

            echo "Akun {$user['email']} berhasil dibuat.<br>";
        }
    }
}
