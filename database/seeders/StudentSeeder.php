<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;
use Faker\Factory as Faker;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();
        for ($i = 0; $i < 40; $i++) {
            $field = new Student;
            $field->name = $faker->name;
            $field->email = $faker->email;
            $field->c_code = '91';
            $field->mobile = rand(6000000000, 9999999999);
            $field->current_qualification_level = $faker->numberBetween(17, 22);
            $field->intrested_course_category = $faker->numberBetween(11, 27);
            $field->password = $faker->password(10, 10);
            $field->nationality = $faker->country();
            $field->aadhar = rand(100000000000, 999999999999);
            $field->status = 1;
            $field->source = 'register';
            $field->lead_type = 'new';
            $field->save();
        }
    }
}
