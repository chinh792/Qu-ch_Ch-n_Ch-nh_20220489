@extends('layouts.master')

@section('content')

<div class="row">

    <div class="col-md-3">
        <div class="card bg-primary text-white p-3">
            <h5>Total Courses</h5>
            <h3>{{ $totalCourses }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-success text-white p-3">
            <h5>Total Revenue</h5>
            <h3>{{ $totalRevenue }}</h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card bg-warning text-white p-3">
            <h5>Total Students</h5>
            <h3>{{ $totalStudents }}</h3>
        </div>
    </div>

</div>

<hr>

<h4>Top Course (nhieu hoc vien nhat)</h4>
<p>
    {{ $topCourse->name ?? '' }} 
    ({{ $topCourse->students_count ?? 0 }} hoc vien)
</p>

@endsection