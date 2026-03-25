@extends('layout.app')

@section('content')
    <p>Name: {{ $name }}</p>
    <p>Welcome to your dashboard!</p>
    <p>@upper('hello student')</p>
@endsection