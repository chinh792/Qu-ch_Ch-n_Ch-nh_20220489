@extends('layouts.master')

@section('content')

<h2>Sua lesson</h2>

<form action="/lesson/update/{{ $lesson->id }}" method="POST">
@csrf

<input name="title" value="{{ $lesson->title }}" class="form-control"><br>

<textarea name="content" class="form-control">{{ $lesson->content }}</textarea><br>

<input name="video_url" value="{{ $lesson->video_url }}" class="form-control"><br>

<input name="order" value="{{ $lesson->order }}" class="form-control"><br>

<button class="btn btn-warning">Cap nhat</button>

</form>

@endsection