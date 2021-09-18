<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\User;
use Faker\Provider\Lorem;
use Illuminate\Database\Seeder;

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
            "email"=>"admin@admin.ru",
            "password"=>"savva2004"
        ]);
    }
}
