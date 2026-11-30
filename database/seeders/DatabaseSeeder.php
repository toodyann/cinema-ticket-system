<?php

namespace Database\Seeders;

use App\Models\Hall;
use App\Models\Movie;
use App\Models\Screening;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        User::query()->firstOrCreate(['email' => 'viewer@example.test'], [
            'name' => 'Глядач',
            'password' => 'local-demo-only',
        ]);

        $hall = Hall::query()->firstOrCreate(['name' => 'Зал 1']);

        foreach (range(1, 5) as $number) {
            Seat::query()->firstOrCreate(['hall_id' => $hall->id, 'row_label' => 'А', 'number' => $number]);
        }

        foreach (['Квиток до Карпат' => 'adventure', 'Нічна прем’єра' => 'drama'] as $title => $genre) {
            $movie = Movie::query()->firstOrCreate(['title' => $title], [
                'genre' => $genre,
                'synopsis' => 'Показ у вечірній програмі кінотеатру.',
                'published' => true,
            ]);

            Screening::query()->firstOrCreate(['movie_id' => $movie->id, 'hall_id' => $hall->id], [
                'starts_at' => now()->addDays(3)->setHour(18)->setMinute(0)->setSecond(0),
                'price_cents' => 15000,
            ]);
        }
    }
}
