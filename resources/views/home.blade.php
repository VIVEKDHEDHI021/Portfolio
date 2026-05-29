
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            min-height:100vh;
            background:linear-gradient(135deg,#2193b0,#6dd5ed);
        }

        .navbar{
            background:rgba(255,255,255,0.15) !important;
            backdrop-filter:blur(12px);
            box-shadow:0 4px 20px rgba(0,0,0,0.15);
            padding:12px 20px;
        }

        .navbar-brand{
            color:white !important;
            font-size:24px;
            font-weight:700;
        }

        .nav-link{
            color:white !important;
            font-weight:500;
            margin:0 8px;
            transition:0.3s;
            border-radius:8px;
            padding:8px 14px !important;
        }

        .nav-link:hover{
            background:rgba(255,255,255,0.2);
            transform:translateY(-2px);
        }

        .hero-section{
            text-align:center;
            color:white;
            padding:120px 20px;
        }

        .hero-section h1{
            font-size:60px;
            font-weight:700;
            margin-bottom:15px;
        }

        .hero-section p{
            font-size:20px;
            opacity:0.9;
        }

        .hero-btn{
            margin-top:20px;
            padding:12px 30px;
            border:none;
            border-radius:30px;
            background:white;
            color:#2193b0;
            font-weight:600;
            text-decoration:none;
            display:inline-block;
        }

        .hero-btn:hover{
            transform:translateY(-2px);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">

        <a class="navbar-brand" href="#">
            MyPortfolio
        </a>

        <button class="navbar-toggler bg-light"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link active" href="/home">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/skills">
                        Skills
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/projects">
                        Projects
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/contact">
                        Contact
                    </a>
                </li>

            </ul>

        </div>
    </div>
</nav>

<div class="hero-section">

    <h1> WELCOM</h1>

    <p>
        Modern Laravel Dashboard UI with Bootstrap
    </p>

   

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

