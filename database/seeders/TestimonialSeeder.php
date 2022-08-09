<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Testimonial;
use Faker\Factory as Faker;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();
        for ($i = 0; $i < 20; $i++) {
            if ($i < 10) {
                $in = '1655362970.jpg';
                $ip = 'uploads/testimonials/1655362970.jpg';
            } else {
                $in = '1655363014.jpg';
                $ip = 'uploads/testimonials/1655363014.jpg';
            }
            $rating = $faker->numberBetween(2, 5);
            $title = $faker->text(8);
            $designation = $faker->text(8);
            $review = $faker->text(50);

            $event = new Testimonial;
            $event->image_name = $in;
            $event->image_path = $ip;
            $event->name = $faker->name;
            $event->rating = $rating;
            $event->designation = $designation;
            $event->review = $review;
            $event->title = $title;
            $event->save();
        }
    }
}
