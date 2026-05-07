<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class MainSeeder extends Seeder
{
    public function run()
    {
        $faker = Factory::create('id_ID');

        // Users
        $users = [
            [
                'nama' => 'Admin Kuliner',
                'email' => 'admin@kuliner.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama' => 'Kontributor Jajanan',
                'email' => 'kontri@kuliner.com',
                'password' => password_hash('password123', PASSWORD_DEFAULT),
                'role' => 'kontributor',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('users')->insertBatch($users);

        // Categories
        $categories = [
            ['nama' => 'Makanan Berat'],
            ['nama' => 'Jajanan Tradisional'],
            ['nama' => 'Minuman Segar'],
            ['nama' => 'Dessert'],
        ];
        $this->db->table('categories')->insertBatch($categories);

        // Tags
        $tags = [
            ['nama' => 'Pedas'],
            ['nama' => 'Manis'],
            ['nama' => 'Gurih'],
            ['nama' => 'Murah'],
            ['nama' => 'Legendaris']
        ];
        $this->db->table('tags')->insertBatch($tags);

        // Places
        $places = [];
        for ($i = 0; $i < 25; $i++) {
            $places[] = [
                'user_id' => $faker->randomElement([1, 2]),
                'category_id' => $faker->numberBetween(1, 4),
                'nama' => $faker->company . ' Kuliner',
                'alamat' => $faker->address,
                'deskripsi' => $faker->paragraph,
                'lat' => $faker->latitude(-8.0, -6.0),
                'lng' => $faker->longitude(106.0, 110.0),
                'foto' => null,
                'status' => 'approved',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];
        }
        $this->db->table('places')->insertBatch($places);
    }
}
