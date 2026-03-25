@extends('layout.app')

@section('content')
    <h1>Student Dashboard</h1>

    {{-- School Name (View Composer) --}}
    <p>School: {{ $school }}</p>

    {{-- Student Info --}}
    <h3>Student Info</h3>
    <p>Name: @upper($student['name'])</p>
    <p>Age: {{ $student['age'] }}</p>
    <p>Section: @lower($student['section'])</p>

    {{-- Subject List (foreach) --}}
    <h3>Subjects</h3>
    <ul>
        @foreach($student['subjects'] as $subject)
            <li>{{ $subject }}</li>
        @endforeach
    </ul>

    {{-- Condition (if) --}}
    <h3>Status</h3>
    @if(count($student['subjects']) >= 5)
        <p class="text-success">Full Course Load</p>
    @else
        <p class="text-warning">Part-time Load</p>
    @endif
@endsection