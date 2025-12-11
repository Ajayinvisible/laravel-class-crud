@extends('layouts.app')

@section('content')
    <h1>This is Post data</h1>
    <ol>
        @forelse ($posts as $post)
            <li>
                <a href="{{ route('post.show', $post->id) }}">
                    <h2>{{ $post->title }}</h2>
                </a>
            </li>
        @empty
            <p>No Data found</p>
        @endforelse
    </ol>
@endsection
