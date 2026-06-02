
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skills</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body{
            min-height:100vh;
            background:linear-gradient(135deg,#2193b0,#6dd5ed);
        }

        .page-title{
            text-align:center;
            color:white;
            font-size:48px;
            font-weight:800;
            margin-bottom:50px;
            text-shadow:0 4px 15px rgba(0,0,0,0.3);
        }

        .skill-card{
            aspect-ratio:1/1;

            background:rgb(193,248,248);

            border-radius:20px;

            display:flex;
            flex-direction:column;
            align-items:center;
            justify-content:center;
            gap:15px;

            box-shadow:0 8px 25px rgba(0,0,0,0.15);

            transition:0.4s;
            cursor:pointer;

            overflow:hidden;
            position:relative;
        }

        .skill-card::before{
            content:"";
            position:absolute;

            top:0;
            left:-100%;

            width:100%;
            height:100%;

            background:linear-gradient(
                120deg,
                transparent,
                rgba(255,255,255,0.4),
                transparent
            );

            transition:0.6s;
        }

        .skill-card:hover::before{
            left:100%;
        }

        .skill-card:hover{
            transform:translateY(-10px);
            box-shadow:
                0 15px 35px rgba(0,0,0,0.25),
                0 0 25px rgba(255,255,255,0.2);
        }

        .skill-icon{
            font-size:65px;
            color:#2193b0;
        }

        .skill-card span{
            font-size:22px;
            font-weight:700;
            color:#222;
        }
    </style>
</head>

<body>

@include('layouts.nav')

<div class="container py-5">

    <h1 class="page-title">My Skills</h1>

    <div class="row g-4">

        <div class="col-md-3">
            <div class="skill-card">
                <i class="bi bi-filetype-html skill-icon"></i>
                <span>HTML</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="skill-card">
                <i class="bi bi-filetype-css skill-icon"></i>
                <span>CSS</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="skill-card">
                <i class="bi bi-bootstrap-fill skill-icon"></i>
                <span>Bootstrap</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="skill-card">
                <i class="bi bi-filetype-js skill-icon"></i>
                <span>JavaScript</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="skill-card">
                <i class="bi bi-filetype-php skill-icon"></i>
                <span>PHP</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="skill-card">
                <i class="bi bi-layers-fill skill-icon"></i>
                <span>Laravel</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="skill-card">
                <i class="bi bi-database-fill skill-icon"></i>
                <span>MySQL</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="skill-card">
                <i class="bi bi-filetype-jsx skill-icon"></i>
                <span>React</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="skill-card">
                <i class="bi bi-filetype-py skill-icon"></i>
                <span>Python</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="skill-card">
                <i class="bi bi-git skill-icon"></i>
                <span>Git</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="skill-card">
                <i class="bi bi-github skill-icon"></i>
                <span>GitHub</span>
            </div>
        </div>

        <div class="col-md-3">
            <div class="skill-card">
                <i class="bi bi-bar-chart-fill skill-icon"></i>
                <span>Data Analysis</span>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

