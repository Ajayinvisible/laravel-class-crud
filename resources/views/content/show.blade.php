@extends('layouts.app')

@section('content')
    <h1>{{ $content->title }}</h1>
    <p>{!! $content->meta_description !!}</p>
    <p>{!! $content->description !!}</p>

    <form action="{{ route('content.destroy', $content->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
@endsection
