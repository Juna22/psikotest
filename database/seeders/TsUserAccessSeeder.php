<?php

namespace Database\Seeders;

use App\Models\User_access;
use Illuminate\Database\Seeder;

class TsUserAccessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $arrInput = array();
        for ($i = 1; $i <= 13; $i++) {
            $arrInput[] = array(
                'username' => 'admin',
                'menuid' => $i,
                'view' => 't',
                'add' => 't',
                'edit' => 't',
                'delete' => 't',
            );
        }


        User_access::insert($arrInput);
    }
}