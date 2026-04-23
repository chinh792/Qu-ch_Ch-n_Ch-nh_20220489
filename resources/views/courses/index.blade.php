@extends('layouts.master')

@section('content')

<form method="GET" class="row mb-3">

    <div class="col">
        <input name="keyword" class="form-control" placeholder="Search">
    </div>

    <div class="col">
        <input name="min_price" class="form-control" placeholder="Min price">
    </div>

    <div class="col">
        <input name="max_price" class="form-control" placeholder="Max price">
    </div>

    <div class="col">
        <select name="status" class="form-control">
            <option value="">All</option>
            <option value="draft">Draft</option>
            <option value="published">Published</option>
        </select>
    </div>

    <div class="col">
        <select name="sort" class="form-control">
            <option value="">Sort</option>
            <option value="price_asc">Price ↑</option>
            <option value="price_desc">Price ↓</option>
        </select>
    </div>

    <div class="col">
        <button class="btn btn-primary">Filter</button>
    </div>

</form>

<x-alert />

<x-table>
<tr>
    <th>Name</th>
    <th>Price</th>
    <th>Status</th>
    <th>Lessons</th>
    <th>Image</th>
    <th>Action</th>
</tr>

@foreach($courses as $c)
<tr>
    <td>{{ $c->name }}</td>
    <td>{{ $c->price }}</td>

    <td>
        @if($c->status == 'published')
            <span class="badge bg-success">Published</span>
        @else
            <span class="badge bg-secondary">Draft</span>
        @endif
    </td>

    <td>{{ $c->lessons->count() }}</td>

    <td>
        @if($c->image)
            <img src="/uploads/{{ $c->image }}" width="80">
        @endif
    </td>

    <td>
        <a href="/courses/edit/{{ $c->id }}" class="btn btn-warning btn-sm">Edit</a>
        <a href="/courses/delete/{{ $c->id }}" class="btn btn-danger btn-sm">Delete</a>
    </td>
</tr>
@endforeach
</x-table>

{{ $courses->links() }}

@endsection