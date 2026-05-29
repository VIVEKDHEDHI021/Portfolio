
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            margin:0;
            background:linear-gradient(135deg,#2193b0,#6dd5ed);
            min-height:100vh;
        }

        .navbar{
            background:rgba(255,255,255,0.15) !important;
            backdrop-filter:blur(10px);
            box-shadow:0 4px 20px rgba(0,0,0,0.15);
        }

        .navbar-brand{
            color:white !important;
            font-size:24px;
            font-weight:700;
        }

        .nav-link{
            color:white !important;
            font-weight:500;
            margin:0 5px;
            border-radius:8px;
            transition:0.3s;
        }

        .nav-link:hover{
            background:rgba(255,255,255,0.2);
            transform:translateY(-2px);
        }

        .btn-logout{
    background:white;
    color:#2193b0;
    font-weight:600;
    border-radius:20px;
    padding:8px 18px;
    text-decoration:none;
    display:inline-flex;
    align-items:center;
    justify-content:center;
}

        .btn-logout:hover{
            background:#f8f9fa;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">

        <a class="navbar-brand" href="#">
            🚀 MyPortfolio
        </a>

        <button class="navbar-toggler bg-light"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto ">

                <li class="nav-item">
                    <a class="nav-link active" href="/dashboard">
                        Dashboard
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/skills">
                        Skills
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/project">
                        Projects
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/profile">
                        Profile
                    </a>
                </li>

                <li class="nav-item ms-3">
                    <a class="btn-logout" href="/">
                        Logout
                    </a>
                </li>

            </ul>

        </div>

    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

