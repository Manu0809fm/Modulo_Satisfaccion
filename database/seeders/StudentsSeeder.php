<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentsSeeder extends Seeder
{
    public function run()
    {
        DB::table('students')->insert([
            [
                'id' => 10,
                'student_id' => 10,
                'user_id' => 10,
                'first_name' => 'JUAN JOSE',
                'last_name' => 'AGUILAR VILLAFANA',
                'email' => 'juan.aguilar@example.com',
                'status' => 'active',
            ],
            [
                'id' => 11,
                'student_id' => 11,
                'user_id' => 11,
                'first_name' => 'ANDERZON JUNIOR',
                'last_name' => 'LUJAN TRUJILLO',
                'email' => 'anderzon.lujan@example.com',
                'status' => 'active',
            ],
            [
                'id' => 12,
                'student_id' => 12,
                'user_id' => 12,
                'first_name' => 'ANDERZON DICA',
                'last_name' => 'PORTAL IBAÑEZ',
                'email' => 'anderzon.portal@example.com',
                'status' => 'active',
            ],
            [
                'id' => 13,
                'student_id' => 13,
                'user_id' => 13,
                'first_name' => 'NILTON',
                'last_name' => 'RAMOS ENCARNACION',
                'email' => 'niltonencarnacion17@gmail.com',
                'status' => 'active',
            ],
            [
                'id' => 14,
                'student_id' => 14,
                'user_id' => 14,
                'first_name' => 'JOSE MANUEL',
                'last_name' => 'VASQUEZ RAMOS',
                'email' => 'jose.vasquez@example.com',
                'status' => 'active',
            ],
            [
                'id' => 15,
                'student_id' => 15,
                'user_id' => 15,
                'first_name' => 'CESAR ALEXANDER',
                'last_name' => 'QUEZADA CHORRES',
                'email' => 'cesar.quezada@example.com',
                'status' => 'active',
            ],
            [
                'id' => 16,
                'student_id' => 16,
                'user_id' => 16,
                'first_name' => 'RANDALL ANTONIO',
                'last_name' => 'LEYTON ROSALES',
                'email' => 'randall.leyton@example.com',
                'status' => 'active',
            ],
            [
                'id' => 17,
                'student_id' => 17,
                'user_id' => 17,
                'first_name' => 'JOSE ANTONIO',
                'last_name' => 'TORRES MILLA',
                'email' => 'jose.torres@example.com',
                'status' => 'active',
            ],
            [
                'id' => 18,
                'student_id' => 18,
                'user_id' => 18,
                'first_name' => 'RONALD FABRIZIO',
                'last_name' => 'HURTADO RAMOS',
                'email' => 'ronald.hurtado@example.com',
                'status' => 'active',
            ],
            [
                'id' => 19,
                'student_id' => 19,
                'user_id' => 19,
                'first_name' => 'JHOAN ANTONI',
                'last_name' => 'CRUZ CASTILLO',
                'email' => 'jhoan.cruz@example.com',
                'status' => 'active',
            ],
            [
                'id' => 20,
                'student_id' => 20,
                'user_id' => 20,
                'first_name' => 'LUIS ANGEL',
                'last_name' => 'CONZALES BERROCAL',
                'email' => 'luis.conzales@example.com',
                'status' => 'active',
            ],
            [
                'id' => 21,
                'student_id' => 21,
                'user_id' => 21,
                'first_name' => 'ANGEL WILFREDO',
                'last_name' => 'BUSTAMANTE PALACIOS',
                'email' => 'angel.bustamante@example.com',
                'status' => 'active',
            ],
        ]);
    }
}

