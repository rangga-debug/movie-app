<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MovieService;

class MovieController extends Controller
{
    protected $movieService;

    public function __construct(MovieService $movieService)
    {
        $this->movieService = $movieService;
    }

    public function index()
    {
        $movies = $this->movieService->getAllMovies();

        return view('movies.index', compact('movies'));
    }

    public function store(Request $request)
    {
        $this->movieService->createMovie($request->all());

        return redirect()->back();
    }
}