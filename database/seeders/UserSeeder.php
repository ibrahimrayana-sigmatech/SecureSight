<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         DB::table('users')->where('email', 'installer@mageni.net')->update([
            'name' => 'AKSecure Security',
            'email' => 'aziz.kahloul@esprit.tn',
            'password' => Hash::make('26101992Azyz'),
        ]);
    }
}
