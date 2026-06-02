
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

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

        .logo{
            text-align:center;
            font-size:50px;
            margin-bottom:10px;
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

<div class="container mt-5" style="width: 500px; margin: auto;">

    <div class="logo">
        
    </div>

    <div class="heading">
        <h2>Welcome Back</h2>
        <p>Login to your account</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="/login" method="post">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email address</label>
            <input type="email"
                   class="form-control"
                   id="exampleInputEmail1"
                   aria-describedby="emailHelp"
                   name="email">

            <div id="emailHelp" class="form-text">
                We'll never share your email with anyone else.
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password"
                   class="form-control"
                   id="exampleInputPassword1"
                   name="password">
        </div>

        <button type="submit" class="btn btn-primary">
            Login
        </button>
        <div class="bottom-text">
        forgot your password?
        <a href="/forgot-password">Reset Password</a>
    </div>
    </form>

    <div class="bottom-text">
        Don't have an account?
        <a href="/">Register Now</a>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```
