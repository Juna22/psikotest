<?php

namespace Database\Seeders;

use App\Models\User_access_plant;
use Illuminate\Database\Seeder;

class TsUserAccessPlantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $arrInput = array();
        for ($i = 0; $i <= 5; $i++) {
            $arrInput[] = array(
                'username' => 'admin',
                'plant' => $i,
            );
        }


        User_access_plant::insert($arrInput);
    }
}