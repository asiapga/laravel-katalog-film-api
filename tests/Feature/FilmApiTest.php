<?php

namespace Tests\Feature;

use App\Models\Film;
use Database\Seeders\FilmSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class FilmApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_18_api_scenarios(): void
    {
        $email = 'mahasiswa.demo@example.com';
        $password = 'password123';

        $this->postJson('/api/register', [
            'name' => 'Mahasiswa Demo',
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertStatus(201)->assertJsonStructure(['access_token', 'user']);

        $this->postJson('/api/register', [
            'name' => 'Mahasiswa Demo',
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $password,
        ])->assertStatus(422);

        $login = $this->postJson('/api/login', [
            'email' => $email,
            'password' => $password,
        ]);
        $login->assertStatus(200)->assertJsonStructure(['access_token']);
        $token = $login->json('access_token');

        $this->postJson('/api/login', [
            'email' => $email,
            'password' => 'password-salah',
        ])->assertStatus(401);

        $this->getJson('/api/films')->assertStatus(200);

        $this->seed(FilmSeeder::class);
        $firstFilm = Film::firstOrFail();
        $this->getJson('/api/films/'.$firstFilm->id)->assertStatus(200);

        $this->postJson('/api/films', [
            'title' => 'Test Tanpa Token',
            'genre' => 'Drama',
            'duration' => 100,
        ])->assertStatus(401);

        $headers = ['Authorization' => 'Bearer '.$token];
        $created = $this->withHeaders($headers)->postJson('/api/films', [
            'title' => 'The Test Movie',
            'genre' => 'Drama',
            'duration' => 98,
        ]);
        $created->assertStatus(201);
        $filmId = $created->json('data.id');

        $this->withHeaders($headers)->postJson('/api/films', [
            'title' => '',
            'genre' => 'A',
            'duration' => 0,
        ])->assertStatus(422);

        $this->withHeaders($headers)->putJson('/api/films/'.$filmId, [
            'title' => 'The Test Movie Updated',
            'genre' => 'Sci-Fi',
            'duration' => 105,
        ])->assertStatus(200);

        $this->withHeaders($headers)->patchJson('/api/films/'.$filmId, [
            'duration' => 110,
        ])->assertStatus(200);

        $this->getJson('/api/films/99999')->assertStatus(404);

        $this->withHeaders($headers)->delete('/api/films/'.$filmId)
            ->assertNoContent();

        $this->getJson('/api/films/'.$filmId)->assertStatus(404);

        $this->withHeaders($headers)->getJson('/api/profile')->assertStatus(200);

        Auth::forgetGuards();
        $this->withHeaders([
            'Authorization' => 'Bearer token-palsu-123',
        ])->getJson('/api/profile')->assertStatus(401);

        $this->withHeaders($headers)->postJson('/api/logout')->assertStatus(200);

        Auth::forgetGuards();
        $this->withHeaders($headers)->getJson('/api/profile')->assertStatus(401);
    }

    public function test_unauthenticated_api_request_without_accept_header_returns_json(): void
    {
        $response = $this->get('/api/profile');

        $response->assertUnauthorized()
            ->assertJson([
                'message' => 'Unauthenticated. Token tidak valid atau tidak ditemukan.',
            ]);
    }
}
