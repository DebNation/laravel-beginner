@extends('layouts.base')

@section('title', 'Products Page')

@section('content')
    <div class="font-bold">
        Products are
    </div>
    @foreach ($items as $item)
        <p>

            <a class="px-2 py-1 underline" href="/products/{{ $item['id'] }}">
                {{ $item['name'] }}</a>

        </p>
    @endforeach
@endsection
