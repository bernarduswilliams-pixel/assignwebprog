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
                        <a class="nav-link active" href="{{ url('/writers') }}">Writers</a>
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

    <div class="container mt-4">
        <div class="container content">
            <h1 class="text-center mb-5">Our Writers:</h1>

            <div class="row justify-content-center">
                <div class="col-md-4 text-center mb-4">
                    <div class="writer-card">
                        <div class="writer-image">
                            <img src="{{ asset('images/writer1.jpeg') }}" alt="Writer" class="rounded-circle" style="width: 200px; height: 200px; object-fit: cover;">
                        </div>
                        <h3 class="mt-3">John Doe</h3>
                        <p class="text-muted">Specialist Interactive Multimedia</p>
                    </div>
                </div>

                <div class="col-md-4 text-center mb-4">
                    <div class="writer-card">
                        <div class="writer-image">
                            <img src="{{ asset('images/writer2.jpg') }}" alt="Writer" class="rounded-circle" style="width: 200px; height: 200px; object-fit: cover;">
                        </div>
                        <h3 class="mt-3">Jane Smith</h3>
                        <p class="text-muted">Specialist Software Engineering</p>
                    </div>
                </div>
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
