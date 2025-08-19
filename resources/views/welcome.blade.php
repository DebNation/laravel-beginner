@extends('layouts.base')

@section('title', 'Welcome Page')

@section('content')
    <div class = "flex flex-col items-center justify-center min-h-screen">
        This is Home Page

        <div class="rounded-lg bg-amber-700 p-2">
            <a href="/about">About Page</a>
        </div>
    <div>
        THe time is {{ time()}}
    </div>

    </div>



@endsection
