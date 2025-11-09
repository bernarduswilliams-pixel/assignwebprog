<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">EduFair</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Category
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ url('/category/interactive-multimedia') }}">Interactive Multimedia</a></li>
                            <li><a class="dropdown-item" href="{{ url('/category/software-engineering') }}">Software Engineering</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/writers') }}">Writers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/popular') }}">Popular</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/about') }}">About Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Image Placeholder -->
        <div class="hero-image">
            <img src="{{ asset('images/discuss.jpg') }}" alt="" class="w-100 h-100">
        </div>

    <div class="container content">
        <!-- Course Cards -->
        <div class="course-card">
            <div class="course-image">
                <img src="{{ asset('images/inmed.png') }}" alt="" class="w-100 h-100">
            </div>
            <div class="course-content">
                <h3>Interactive Multimedia</h3>
                <p>Interactive Multimedia adalah sebuah integrasi dari berbagai bentuk konten digital seperti teks, grafik, animasi, audio, dan video
                    untuk interaksi aktif dengan pengguna.</p>
                <a href="{{ url('/category/interactive-multimedia') }}" class="read-more-btn">read more...</a>
            </div>
        </div>

        <div class="course-card">
            <div class="course-image">
                <img src="{{ asset('images/softeng.png') }}" alt="" class="w-100 h-100">
            </div>
            <div class="course-content">
                <h3>Software Engineering</h3>
                <p>Software Engineering adalah disiplin ilmu yang mencakup pengembangan dan pemeliharaan sistem perangkat lunak yang sistematis dan terstruktur.</p>
            <a href="{{ url('/category/software-engineering') }}" class="read-more-btn">read more...</a>
            </div>
        </div>
    </div>

    <footer class="footer">
        <div class="container">
            EduFun2024 | Web Programming | Bernardus William Santosa | 2702262532
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
