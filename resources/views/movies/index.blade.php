@extends('layouts.app')

@section('content')

<h2>Daftar Movie Terbaik</h2>

<form action="/movies" method="POST">
    @csrf

    <input type="text" name="title" placeholder="Title">
    <input type="text" name="genre" placeholder="Genre">
    <input type="number" name="year" placeholder="Year">

    <button type="submit">
        Tambah Movie
    </button>
</form>

<hr>

@foreach($movies as $movie)
    <p>
        {{ $movie->title }} -
        {{ $movie->genre }} -
        {{ $movie->year }}
    </p>
@endforeach

@endsection