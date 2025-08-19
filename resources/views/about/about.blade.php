@extends('layouts.base')

@section('title', 'About Page')
@section('content')
    <div class = "flex flex-col items-center justify-center min-h-screen">
        This is about Page and I am {{ $name }}

        <div class="rounded-lg bg-blue-700 p-2">
            <a href="/">Go to Home Page</a>
        </div>

    </div>

@endSection
