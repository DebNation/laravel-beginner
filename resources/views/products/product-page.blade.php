@extends('layouts.base')

@section('title', 'Products Page')

@section('content')
    <div>

        <p>
            id: {{ $item['id'] }}
        </p>
        <p>
            Product Name: {{ $item['name'] }}
        <p>

        </p>
        Category:
        @foreach ($item['tags'] as $tag)
            {{ $tag }},
        @endforeach

        </p>

    </div>
@endsection
