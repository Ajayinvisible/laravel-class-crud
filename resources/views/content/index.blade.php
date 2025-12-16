@extends('layouts.app')

@section('content')
    <h1>This is Post data</h1>
    <ol>
        @forelse ($contents as $post)
            <li>
                <a href="{{ route('content.show', $post->id) }}">
                    <h2>{{ $post->title }}</h2>
                </a>
            </li>
        @empty
            <p>No Data found</p>
        @endforelse
    </ol>
@endsection
