@extends('layouts.app')

@section('content')
    <h1>This is Post edit</h1>

    @include('post.form.__partials-form', ['post' =>$post])
@endsection
