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
                        <a class="nav-link" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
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

    <div class="container content">
        <div class="category-header">
            <h2 class="text-center mb-4">Interactive Multimedia</h2>
        </div>

        <!-- Course Cards -->
       <div class="course-card">
            <div class="course-image">
                <img src="{{ asset('images/design.jpg') }}" alt="Design Fundamentals" class="w-100 h-100">
            </div>
            <div class="course-content">
                <h3>Design Fundamentals</h3>
                <p>Mata kuliah dasar yang membahas prinsip-prinsip desain seperti warna, tipografi, layout, dan komposisi. Memberikan fondasi penting untuk pengembangan multimedia interaktif.</p>
                <a href="/category/interactive-multimedia/design" class="read-more-btn">read more...</a>
            </div>
        </div>

        <div class="course-card">
            <div class="course-image">
                <img src="{{ asset('images/animation.jpg') }}" alt="Animation" class="w-100 h-100">
            </div>
            <div class="course-content">
                <h3>Animation Principles</h3>
                <p>Mempelajari 12 prinsip dasar animasi dan penerapannya dalam pembuatan konten multimedia yang dinamis. Mencakup teknik traditional animation hingga motion graphics modern.</p>
                <a href="/category/interactive-multimedia/animation" class="read-more-btn">read more...</a>
            </div>
        </div>

        <div class="course-card">
            <div class="course-image">
                <img src="{{ asset('images/interactive.jpg') }}" alt="Interactive Design" class="w-100 h-100">
            </div>
            <div class="course-content">
                <h3>Interactive Design</h3>
                <p>Fokus pada pembuatan konten interaktif dengan menggabungkan elemen visual, audio, dan interaksi pengguna. Mencakup web design, mobile apps, dan instalasi interaktif.</p>
                <a href="/category/interactive-multimedia/interaction" class="read-more-btn">read more...</a>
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
