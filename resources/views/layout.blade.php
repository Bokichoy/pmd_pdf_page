<!DOCTYPE html>
<html>
<head>
    <title>PMD Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

<div class="container mt-3">

    <!-- Logo + Title -->
    <div class="d-flex align-items-center mb-3">
        <img src="https://circular.pmd.gov.pk/new/template/img/web-logo.png"
             style="height: 80px;" class="me-3">
        <h2>Pakistan Meteorological Department</h2>
    </div>

    <!-- NAV BAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">Home</a>
            <a class="navbar-brand" href="{{ route('upload') }}">Upload PDF</a>
            <a class="navbar-brand" href="#">Contact</a>
            <a class="navbar-brand" href="#">About</a>
            
            <form method="POST" action="{{ route('logout') }}" class="ms-auto">
                @csrf
                <button class="btn btn-danger">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Page Body -->
    @yield('content')

</div>

</body>
</html>
