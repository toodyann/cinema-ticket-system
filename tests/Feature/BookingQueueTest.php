<?php

namespace Tests\Feature;

use App\Jobs\SendBookingConfirmation;
use App\Models\Booking;
use App\Models\Hall;
use App\Models\Movie;
use App\Models\Screening;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class BookingQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_reservation_queues_its_confirmation_after_commit(): void
    {
        Queue::fake();

        $user = User::query()->create([
            'name' => 'Buyer', 'email' => 'buyer@example.test', 'password' => 'test-pass',
        ]);
        $movie = Movie::query()->create(['title' => 'Film', 'genre' => 'drama', 'published' => true]);
        $hall = Hall::query()->create(['name' => 'Hall 1']);
        $screening = Screening::query()->create([
            'movie_id' => $movie->id, 'hall_id' => $hall->id,
            'starts_at' => now()->addHour(), 'price_cents' => 12000,
        ]);
        $seat = Seat::query()->create(['hall_id' => $hall->id, 'row_label' => 'A', 'number' => 1]);

        $headers = ['Authorization' => 'Bearer '.$user->createToken('test', ['bookings'])->plainTextToken];
        $payload = ['screening_id' => $screening->id, 'seat_id' => $seat->id];

        $response = $this->postJson('/api/v1/bookings', $payload, $headers)->assertCreated();
        $bookingId = $response->json('data.id');

        $this->assertDatabaseHas('bookings', [
            'id' => $bookingId, 'user_id' => $user->id, 'seat_id' => $seat->id, 'price_cents' => 12000,
        ]);
        Queue::assertPushed(SendBookingConfirmation::class, fn ($job) => $job->bookingId === $bookingId && $job->afterCommit);
        Queue::assertPushedOn('notifications', SendBookingConfirmation::class);

        $this->postJson('/api/v1/bookings', $payload, $headers)
            ->assertUnprocessable()
            ->assertJsonValidationErrors('seat_id');
        Queue::assertPushed(SendBookingConfirmation::class, 1);
        $this->assertSame(1, Booking::query()->count());
    }
}
