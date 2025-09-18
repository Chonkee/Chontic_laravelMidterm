<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('public/css/bootstrap.css') }}"/>
</head>
<body>
    <div>
        <nav class="navbar navbar-expand-lg shadow-light bg-black fixed-top">
            <h1 class="navbar-brand">Midterm Exam</h1>
            <ul>
                <li><a to="/home">Home</a></li>
                <li><a to="/students">Students</a></li>
                <li><a to="/courses">Courses</a></li>
                <li><a to="/enrollments">Enrollments</a></li>
                <li><a to="/about">About</a></li>
            </ul>
        </nav>
    </div>


    <script src="{{ asset('public/js/bootstrap.bundle.css') }}"></script>
</body>
</html>