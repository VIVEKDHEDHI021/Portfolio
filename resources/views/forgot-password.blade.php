<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#2193b0,#6dd5ed);
            font-family:Arial, Helvetica, sans-serif;
        }

        .container{
            background:#fff;
            padding:35px;
            border-radius:20px;
            box-shadow:0 15px 40px rgba(0,0,0,0.25);
        }

        .heading{
            text-align:center;
            margin-bottom:25px;
        }

        .heading h2{
            font-weight:700;
            color:#333;
        }

        .heading p{
            color:#777;
            margin-bottom:0;
        }

        .form-label{
            font-weight:600;
            color:#444;
        }

        .form-control{
            border-radius:12px;
            padding:12px;
            border:1px solid #ddd;
            transition:all .3s ease;
        }

        .form-control:focus{
            border-color:#764ba2;
            box-shadow:0 0 10px rgba(118,75,162,.25);
        }

        .btn-primary{
            width:100%;
            padding:12px;
            border:none;
            border-radius:12px;
            font-weight:600;
            background:linear-gradient(135deg,#2193b0,#6dd5ed);
            transition:.3s;
        }

        .btn-primary:hover{
            transform:translateY(-2px);
        }

        .alert{
            border-radius:12px;
        }

        .bottom-text{
            text-align:center;
            margin-top:20px;
            color:#666;
        }

        .bottom-text a{
            text-decoration:none;
            font-weight:600;
        }
    </style>
</head>

<body>

<div class="container" style="width:500px;">

    <div class="heading">
        <h2>Forgot Password</h2>
        <p>Enter your email to receive a password reset link</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="/forgot-password" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email"
                   class="form-control"
                   name="email"
                   placeholder="Enter your registered email"
                   required>
        </div>

            <button type="submit" class="btn btn-primary">
            Reset password
        </button>
    </form>

    <div class="bottom-text">
        Remember your password?
        <a href="/login">Login Here</a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>