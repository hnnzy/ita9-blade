<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>

    {{-- Include Navbar --}}
    @include('partials.navbar')

    <div class="container mt-4">
        @yield('content')
    </div>

</body>
</html>