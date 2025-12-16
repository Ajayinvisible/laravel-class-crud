@extends('layouts.app')

@section('content')
    <h1>This is Content edit</h1>

    @include('content.form.__partials-form', ['content' =>$content])
@endsection
