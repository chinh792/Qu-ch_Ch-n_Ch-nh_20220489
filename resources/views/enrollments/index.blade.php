@extends('layouts.master')

@section('content')

<h2>Danh sach hoc vien</h2>

@foreach($courses as $course)

    <h4>
        {{ $course->name }} 
        ({{ $course->students->count() }} hoc vien)
    </h4>

    <ul>
        @foreach($course->students as $s)
            <li>{{ $s->name }} - {{ $s->email }}</li>
        @endforeach
    </ul>

    <hr>

@endforeach

@endsection