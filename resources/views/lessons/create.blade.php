@extends('layouts.master')

@section('content')

<h2>Them lesson</h2>

<form action="/lessons/store/{{ $course->id }}" method="POST">
@csrf

<input name="title" placeholder="Tieu de" class="form-control"><br>

<textarea name="content" class="form-control" placeholder="Noi dung"></textarea><br>

<input name="video_url" placeholder="Video URL" class="form-control"><br>

<input name="order" type="number" placeholder="Thu tu" class="form-control"><br>

<button class="btn btn-success">Luu</button>

</form>

@endsection