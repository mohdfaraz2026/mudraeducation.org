<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use Faker\Factory as Faker;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $faker = Faker::create();
        for ($i = 0; $i < 100; $i++) {
            $title = $faker->text(20);
            $description = $faker->text(250);
            $event = new Event;
            $event->image_name = '1655195554.jpg';
            $event->image_path = 'uploads/events/1655195554.jpg';
            $event->post_by = $faker->name;
            $event->event_date = $faker->dateTimeBetween('+0 days', '+6 months');
            $event->time_start = date('H:i:s', rand(18000, 28800));
            $event->time_end = date('H:i:s', rand(36000, 43200));
            $event->video_link = 'https://www.youtube.com/embed/Y8crm7oULds';
            $event->description = $description;
            $event->title = $title;
            $event->slug = slugify($title);
            $event->save();
        }
    }
}
