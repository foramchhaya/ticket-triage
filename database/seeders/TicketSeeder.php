<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Ticket;
use Faker\Factory as Faker;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        foreach(range(1,25) as $i){
            Ticket::create([
                'subject' => $faker->sentence(),
                'body' => $faker->paragraph(),
                'status' => ['open','in_progress','closed'][rand(0,2)],
                'category' => null,
                'note' => rand(0,1) ? $faker->sentence() : null,
            ]);
        }
    }
}
