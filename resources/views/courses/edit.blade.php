@extends('layouts.master')

@section('content')

<h2>Sua khoa hoc</h2>

@if($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="/courses/update/{{ $course->id }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Ten</label>
        <input type="text" name="name" value="{{ $course->name }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Gia</label>
        <input type="number" name="price" value="{{ $course->price }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Anh hien tai</label><br>
        @if($course->image)
            <img src="/{{ $course->image }}" width="100">
        @endif
    </div>

    <div class="mb-3">
        <label>Chon anh moi</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-warning">Cap nhat</button>
</form>

@endsection