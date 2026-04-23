@extends('layouts.master')

@section('content')

<h2>Thung rac</h2>

<table class="table">
<tr>
    <th>Name</th>
    <th>Action</th>
</tr>

@foreach($courses as $c)
<tr>
    <td>{{ $c->name }}</td>
    <td>
        <a href="/courses/restore/{{ $c->id }}" class="btn btn-success">Khoi phuc</a>
    </td>
</tr>
@endforeach

</table>

@endsection