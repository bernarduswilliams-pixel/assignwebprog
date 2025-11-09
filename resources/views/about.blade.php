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
                        <a class="nav-link active" href="{{ url('/about') }}">About Us</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="about-section">
        <div class="container">
            <div class="about-content text-center">
                <h1 class="mb-5">About EduFun</h1>
                <p class="mb-4">
                    EduFun adalah perusahaan pendidikan berbasis teknologi asal Indonesia.
                    EduFun menyediakan layanan akses pendidikan dalam format tulisan berbahasa Indonesia
                    yang disajikan secara online melalui website.
                </p>
                <p>
                    Hingga Juni 2024, EduFun memiliki lebih dari 10 ribu pengguna. EduFun hadir sebagai
                    bentuk revolusi pendidikan di Indonesia dengan mengedepankan cara berpikir kritis,
                    logis, rasional, dan sumber pengetahuan serta yang terintegrasi terhadap semua
                    mahasiswa/i di Indonesia. EduFun bercita-cita mencetak generasi Indonesia yang
                    memahami ilmu pengetahuan dan cinta belajar.
                </p>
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
