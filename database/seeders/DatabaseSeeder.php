<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        User::create([
            'no_ktp' => '1234567899',
            'id_karyawan' => '',
            'name' => 'Admin',
            'tgl_lahir' => '1994-04-27',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'email_verified_at' => now(),
            'phone' => 'password',
            'plant' => '0',
            'status' => 'Y',
            'is_admin' => 'Y',
            'password' => bcrypt('123456'),
            'reset_password_date' => now(),
            'remember_token' => Str::random(10),
        ]);

        User::create([
            'no_ktp' => '01122567877',
            'id_karyawan' => '',
            'name' => 'Rozy',
            'tgl_lahir' => '1998-01-16',
            'username' => '123456',
            'email' => 'rozy@gmail.com',
            'email_verified_at' => now(),
            'phone' => '123456',
            'plant' => '0',
            'status' => 'Y',
            'is_admin' => 'N',
            'password' => bcrypt('123456'),
            'reset_password_date' => now(),
            'remember_token' => Str::random(10),
        ]);

        $this->call([

            TsUserAccessSeeder::class,
            TsUserAccessPlantSeeder::class,
            MenuSeeder::class,
            PlantSeeder::class,
            TskategoritestSeeder::class,
            TsLeveljabSeeder::class,
            TsGroupTestHeaderSeeder::class,
            TsGroupTestDetailSeeder::class,
            TSSoal1Seeder::class,
            TSSoal2Seeder::class,
            TSSoal3Seeder::class,
            TSSoal4Seeder::class,
            TSSoal5Seeder::class,
            TSSoal6Seeder::class,
            TSSoal7Seeder::class,
            TSSoal8Seeder::class,
            TSSoal9Seeder::class,
            TSSoal10Seeder::class,
            TSSoal11Seeder::class,
            TSSoal12Seeder::class,
            TsInfoforuserSeeder::class,
            TsTestHeaderSeeder::class,
            TsTestDetailSeeder::class
        ]);
    }
}