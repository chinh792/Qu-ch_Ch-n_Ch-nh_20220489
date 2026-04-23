@extends('layouts.master')

@section('content')

<h2>Lesson cua khoa hoc: {{ $course->name }}</h2>

<a href="/lessons/create/{{ $course->id }}" class="btn btn-success">Them lesson</a>

<table class="table mt-3">
<tr>
    <th>Title</th>
    <th>Order</th>
    <th>Action</th>
</tr>

@foreach($lessons as $l)
<tr>
    <td>{{ $l->title }}</td>
    <td>{{ $l->order }}</td>
    <td>
        <a href="/lesson/edit/{{ $l->id }}" class="btn btn-warning btn-sm">Sua</a>
        <a href="/lesson/delete/{{ $l->id }}" class="btn btn-danger btn-sm">Xoa</a>
    </td>
</tr>
@endforeach

</table>

@endsection