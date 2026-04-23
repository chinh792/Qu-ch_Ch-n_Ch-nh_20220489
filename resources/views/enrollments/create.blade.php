@extends('layouts.master')

@section('content')

<h2>Dang ky khoa hoc</h2>

<form action="/enrollments/store" method="POST">
@csrf

<div class="mb-3">
    <input name="name" placeholder="Ten" class="form-control">
</div>

<div class="mb-3">
    <input name="email" placeholder="Email" class="form-control">
</div>

<div class="mb-3">
    <select name="course_id" class="form-control">
        @foreach($courses as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
        @endforeach
    </select>
</div>

<button class="btn btn-success">Dang ky</button>

</form>

@endsection