<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreFilmRequest;
use App\Http\Requests\UpdateFilmRequest;
use App\Http\Resources\FilmResource;
use App\Models\Film;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class FilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => FilmResource::collection(Film::latest()->get()),
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFilmRequest $request): JsonResponse
    {
        $film = Film::create($request->validated());

        return (new FilmResource($film))->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $film = Film::find($id);
        if (! $film) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        return (new FilmResource($film))->response()->setStatusCode(200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFilmRequest $request, string $id): JsonResponse
    {
        $film = Film::find($id);
        if (! $film) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        $film->update($request->validated());

        return (new FilmResource($film))->response()->setStatusCode(200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse|Response
    {
        $film = Film::find($id);
        if (! $film) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        $film->delete();

        return response()->noContent();
    }
}
