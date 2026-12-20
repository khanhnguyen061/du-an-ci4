<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder{
    public function run(){
        $faker = getFaker();
        for($i=0;$i<=5;$i++){
            $data[] = array(
            'name' => $faker->name,
            'email' => $faker->email,
            'password' => rand(0,69).'123'
            );
        }
        //insert 1 du lieu  
        // $this->db->table('users')->insert($data);
        //insert nhieu du lieu
        $this->db->table('users')->insertBatch($data);
    }
}