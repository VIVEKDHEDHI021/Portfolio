
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>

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
        }

        .form-control{
            border-radius:12px;
            padding:12px;
        }

        .btn-primary{
            width:100%;
            padding:12px;
            border:none;
            border-radius:12px;
            font-weight:600;
            background:linear-gradient(135deg,#2193b0,#6dd5ed);
        }

        .bottom-text{
            text-align:center;
            margin-top:20px;
        }
    </style>
</head>
<body>

<div class="container" style="width:500px;">

    <div class="heading">
        <h2>Reset Password</h2>
        <p>Enter your new password</p>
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

    <form action="/reset-password" method="POST">
        @csrf
<input type="hidden" name="email" value="{{ $email }}">
        <div class="mb-3">
            <label class="form-label">New Password</label>
            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter new password"
                required>
        </div>

        <button type="submit" class="btn btn-primary">
            Reset Password
        </button>
    </form>

    <!-- <div class="bottom-text">
        <a href="/login">Back to Login</a>
    </div> -->

</div>

</body>
</html>
```
