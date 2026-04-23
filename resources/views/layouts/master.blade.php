<!DOCTYPE html>
<html>
<head>
    <title>Admin Course</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f6fa;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #2f3640;
            color: white;
        }

        .sidebar a {
            color: white;
            display: block;
            padding: 15px;
            text-decoration: none;
        }

        .sidebar a:hover {
            background: #353b48;
        }

        .content {
            margin-left: 250px;
            padding: 20px;
        }

        .card {
            border-radius: 10px;
        }
    </style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h3 class="text-center py-3">ADMIN</h3>

    <a href="/dashboard"><i class="fa fa-home"></i> Dashboard</a>
    <a href="/courses"><i class="fa fa-book"></i> Courses</a>
    <a href="/enrollments"><i class="fa fa-users"></i> Students</a>
    <a href="/courses/trash"><i class="fa fa-trash"></i> Trash</a>
</div>

<!-- CONTENT -->
<div class="content">

    <!-- HEADER -->
    <div class="d-flex justify-content-between mb-3">
        <h3>Course Management</h3>
        <a href="/courses/create" class="btn btn-primary">+ Add Course</a>
    </div>

    <!-- ALERT -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- MAIN -->
    @yield('content')

</div>

</body>
</html>