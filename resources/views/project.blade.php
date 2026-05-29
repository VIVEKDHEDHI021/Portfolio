```html
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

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

        .project-card{
            height:320px;

            background:rgba(255,255,255,0.18);

            backdrop-filter:blur(12px);
            -webkit-backdrop-filter:blur(12px);

            border:1px solid rgba(255,255,255,0.2);
            border-radius:24px;

            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;

            text-align:center;

            transition:all .4s ease;

            overflow:hidden;
            position:relative;

            box-shadow:
                0 8px 30px rgba(0,0,0,0.15);
        }

        .project-card::before{
            content:"";

            position:absolute;

            top:-50%;
            left:-50%;

            width:200%;
            height:200%;

            background:
                linear-gradient(
                    45deg,
                    transparent,
                    rgba(255,255,255,.15),
                    transparent
                );

            transform:rotate(25deg);
        }

        .project-card:hover{
            transform:translateY(-12px);

            box-shadow:
                0 20px 40px rgba(0,0,0,0.25);
        }

        .project-logo{
            width:90px;
            height:90px;

            background:white;

            border-radius:20px;

            display:flex;
            justify-content:center;
            align-items:center;

            font-size:42px;

            margin-bottom:20px;

            box-shadow:
                0 5px 15px rgba(0,0,0,0.1);
        }

        .project-title{
            color:white;
            font-size:24px;
            font-weight:700;
            margin-bottom:10px;
        }

        .project-type{
            color:rgba(255,255,255,0.9);
            font-size:14px;
            margin-bottom:20px;
        }

        .project-btn{
            text-decoration:none;

            background:white;
            color:#2193b0;

            padding:10px 22px;

            border-radius:30px;

            font-weight:600;

            transition:.3s;
        }

        .project-btn:hover{
            background:#f5f5f5;
        }

    </style>
</head>

<body>

@include('layouts.nav')

<div class="container py-5">

    <h1 class="page-title">
        My Projects
    </h1>

    <div class="row g-4">

        <div class="col-lg-3 col-md-6">
            <div class="project-card">

                <div class="project-logo">
                    🚑
                </div>

                <div class="project-title">
                    GlucoLab
                </div>

                <div class="project-type">
                    Healthcare Application
                </div>

                <a href="#" class="project-btn">
                    View Project
                </a>

            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="project-card">

                <div class="project-logo">
                    📄
                </div>

                <div class="project-title">
                    DocLab
                </div>

                <div class="project-type">
                    Document Management System
                </div>

                <a href="#" class="project-btn">
                    View Project
                </a>

            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="project-card">

                <div class="project-logo">
                    🎓
                </div>

                <div class="project-title">
                    Student Management
                </div>

                <div class="project-type">
                    Education Management System
                </div>

                <a href="#" class="project-btn">
                    View Project
                </a>

            </div>
        </div>

        <div class="col-lg-3 col-md-6">
            <div class="project-card">

                <div class="project-logo">
                    🏏
                </div>

                <div class="project-title">
                    CricLab
                </div>

                <div class="project-type">
                    Cricket Management Platform
                </div>

                <a href="#" class="project-btn">
                    View Project
                </a>

            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```
