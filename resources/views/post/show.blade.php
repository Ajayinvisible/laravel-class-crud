@extends('layouts.app')

@section('content')
    <h1>{{ $post->title }}</h1>
    <p>{!! $post->meta_description !!}</p>
    <p>{!! $post->description !!}</p>

    <form action="{{ route('post.destroy', $post->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
@endsection
