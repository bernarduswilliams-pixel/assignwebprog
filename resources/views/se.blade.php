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
            <h2 class="text-center mb-4">Software Engineering</h2>
        </div>

    <div class="container content">
        <div class="course-card">
            <div class="course-image">
                <img src="{{ asset('images/ux.jpg') }}" alt="UX Design" class="w-100 h-100">
            </div>
            <div class="course-content">
                <h3>UI/UX Design</h3>
                <p>Mata kuliah yang mempelajari tentang desain antarmuka dan pengalaman pengguna dalam aplikasi digital. Fokus pada prinsip desain, wireframing, prototyping, dan user research.</p>
                <a href="/category/software-engineering/ui-ux" class="read-more-btn">read more...</a>
            </div>
        </div>

        <div class="course-card">
            <div class="course-image">
                <img src="{{ asset('images/3d.jpg') }}" alt="3D Modeling" class="w-100 h-100">
            </div>
            <div class="course-content">
                <h3>3D Modeling & Animation</h3>
                <p>Mata kuliah yang mengajarkan teknik pembuatan model 3D dan animasi menggunakan software industri seperti Maya, Blender, atau 3DS Max.</p>
                <a href="/category/software-engineering/3d" class="read-more-btn">read more...</a>
            </div>
        </div>

        <div class="course-card">
            <div class="course-image">
                <img src="{{ asset('images/game.jpg') }}" alt="Game Development" class="w-100 h-100">
            </div>
            <div class="course-content">
                <h3>Game Development</h3>
                <p>Mata kuliah yang membahas tentang pengembangan game, termasuk game design, game mechanics, dan implementasi menggunakan game engine seperti Unity atau Unreal Engine.</p>
                <a href="/category/software-engineering/game" class="read-more-btn">read more...</a>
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
