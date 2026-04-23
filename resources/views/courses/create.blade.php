@extends('layouts.master')

@section('content')

<div class="card p-4 bg-white">

<h4>Them khoa hoc</h4>

<form action="/courses/store" method="POST" enctype="multipart/form-data">
@csrf

<input name="name" class="form-control mb-3" placeholder="Ten khoa hoc">

<input name="price" class="form-control mb-3" placeholder="Gia">

<textarea name="description" class="form-control mb-3" placeholder="Mo ta"></textarea>

<input type="file" name="image" class="form-control mb-3">

<button class="btn btn-success">Luu</button>

</form>

</div>

@endsection