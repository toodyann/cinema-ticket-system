<?php

namespace Tests\Feature;

use App\Models\Movie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MovieCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_filters_published_movies_by_genre_and_sorts(): void
    {
        foreach ([
            ['Zulu', 'drama', true], ['Alpha', 'drama', true],
            ['Hidden', 'drama', false], ['Other', 'adventure', true],
        ] as [$title, $genre, $published]) {
            Movie::query()->create(compact('title', 'genre', 'published'));
        }

        $response = $this->getJson('/api/v1/movies?genre=drama')->assertOk();

        $this->assertSame(['Alpha', 'Zulu'], array_column($response->json('data'), 'title'));
        $response->assertJsonPath('data.0.upcoming_screenings_count', 0)
            ->assertJsonPath('meta.per_page', 12);

        $this->get('/movies?genre=drama')->assertOk()->assertSeeInOrder(['Alpha', 'Zulu'])
            ->assertDontSee('Hidden')->assertDontSee('Other');
    }

    public function test_unpublished_movie_cannot_be_read_by_id(): void
    {
        $hidden = Movie::query()->create(['title' => 'Hidden', 'genre' => 'drama']);
        $this->getJson('/api/v1/movies/'.$hidden->id)->assertNotFound();
    }
}
