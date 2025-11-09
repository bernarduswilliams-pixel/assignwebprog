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

    <div class="container content">
        <!-- Title Section -->
        <div class="category-header">
            <h2>UI/UX Design</h2>
        </div>

        <!-- Main Content Card -->
        <div class="main-content-card">
            <div class="row">
                <div class="col-md-6">
                    <img src="{{ asset('images/softeng.png') }}" alt="UI/UX Design" class="w-100 rounded">
                </div>
                <div class="col-md-6">
                    <div class="content-details">
                        <h1>Apa itu UI/UX Design?</h1>
                        <h2>Beserta Pengertian dan Cara Kerjanya</h2>
                        <div class="content-meta">
                            <p class="date">14 May 2024 | by: John Doe</p>
                        </div>
                        <p class="mt-4">UI/UX Design adalah proses merancang antarmuka dan pengalaman pengguna dalam produk digital. UI (User Interface) berfokus pada tampilan visual, sedangkan UX (User Experience) memastikan produk mudah dan nyaman digunakan.</p>
                        <p>Dalam UI/UX Design, designer perlu memahami kebutuhan pengguna dan prinsip-prinsip desain untuk menciptakan produk yang efektif dan menarik.</p>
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
