<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background:#f4f6f9;
        }

        .login-card{
            border-radius:10px;
            box-shadow:0 10px 30px rgba(0,0,0,0.1);
        }

        .login-header{
            background:#111827;
            color:white;
            padding:20px;
            border-radius:10px 10px 0 0;
            text-align:center;
        }

        .btn-admin{
            background:#111827;
            color:white;
        }

        .btn-admin:hover{
            background:#000;
        }
    </style>

</head>

<body>

<div class="container d-flex align-items-center justify-content-center vh-100">

    <div class="col-md-4">

        <div class="card login-card">

            <div class="login-header">
                <h4>Admin Login</h4>
            </div>

            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        {{$errors->first()}}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.submit') }}">
                    @csrf

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button class="btn btn-admin w-100">
                        Login
                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

</body>
</html>