
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            min-height:100vh;
            background:linear-gradient(135deg,#2193b0,#6dd5ed);
        }

        .profile-card{
            background:rgba(255,255,255,0.18);
            backdrop-filter:blur(12px);

            border-radius:25px;

            padding:40px;

            margin-top:40px;

            box-shadow:0 8px 30px rgba(0,0,0,0.15);
        }

        .profile-img{
            width:180px;
            height:180px;

            border-radius:50%;

            object-fit:cover;

            border:5px solid white;

            box-shadow:0 5px 20px rgba(0,0,0,0.2);
        }

        .profile-name{
            font-size:48px;
            font-weight:800;
            color:white;
            margin-bottom:10px;
        }

        .profile-desc{
            font-size:18px;
            color:white;
            opacity:0.9;
        }

        .contact-card{
            background:rgba(255,255,255,0.18);
            backdrop-filter:blur(12px);

            border-radius:25px;

            padding:30px;

            margin-top:30px;

            box-shadow:0 8px 30px rgba(0,0,0,0.15);
        }

        .contact-title{
            color:white;
            font-size:30px;
            font-weight:700;
            margin-bottom:20px;
        }

        .contact-item{
            color:white;
            font-size:18px;
            margin-bottom:15px;
        }

    </style>

</head>
<body>

@include('layouts.nav')

<div class="container">

    <!-- Profile Section -->

    <div class="profile-card">

        <div class="row align-items-center">

            <div class="col-md-3 text-center">

                
                 <img src="{{ asset('images/download.png') }}" border="0" alt="Profile Image" class="profile-img">
                   

            </div>

            <div class="col-md-9">

                <h1 class="profile-name">
                    Vivek Dhedhi
                </h1>

                <p class="profile-desc">
                    Computer Science Engineering Student |
                    Laravel Developer |
                    React Learner |
                    Python Enthusiast
                </p>

            </div>

        </div>

    </div>

    <!-- Contact Section -->

    <div class="contact-card">

        <h2 class="contact-title">
            Contact Information
        </h2>

        <div class="contact-item">
            <a href="mailto:vivekdhedhei8525@gmail.com" class="text-white">
                📧 Email: vivekdhedhi8525@gmail.com
            </a>
        </div>

        <div class="contact-item">
            📱 Phone: +91 9429442013
        </div>

        <div class="contact-item">
        <a href="https://www.linkedin.com/in/dhedhi-vivek-188b84318" class="text-white" target="_blank">

            💼 LinkedIn
        </a>
        </div>

        <div class="contact-item">
            <a href="https://github.com/VIVEKDHEDHI021" class="text-white" target="_blank">
                🐙 GitHub
            </a>
        </div>

        <div class="contact-item">
            📍 Rajkot, Gujarat, India
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

