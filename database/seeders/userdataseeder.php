<?php

namespace Database\Seeders;

use App\Models\Userform;
use Illuminate\Database\Seeder;

class Userdataseeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 30; $i++) {

            // $userform = new Userform();
            // $userform->name = fake()->name;
            // $userform->email = fake()->unique()->safeEmail;
            // $userform->address = fake()->address;
            // $userform->save();



            userform::create([
                'name' => fake()->name,
                'subject' => fake()->sentence,
                'address' => fake()->address,
                'profile' => fake()->image('public/uploads', 640, 480, null, false)
            ]);
        }
    }
}
