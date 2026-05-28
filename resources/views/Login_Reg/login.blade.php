<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login UI</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{asset('css/star_required.css')}}">
    <style>
    body {
        background: #f5f6fa;
        font-family: 'Poppins', sans-serif;

        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
        background: url('{{ asset("image/backg.jpg") }}') center/cover no-repeat;
    }

    .main-card {
        max-width: 1000px;
        width: 100%;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        display: flex;
    }

    .left-side {
        width: 45%;
        background: url('{{ asset("image/cv1.jpg") }}') center/cover no-repeat;
        position: relative;
        color: #fff;
    }

    .overlay {
        position: absolute;
        bottom: 20px;
        left: 20px;
    }

    .overlay h4 {
        font-weight: 500;
    }

    .right-side {
        width: 55%;
        background: #fff;
        padding: 40px;
    }

    .form-control {
        border-radius: 8px;
    }

    .btn-purple {
        background: linear-gradient(45deg, #6c63ff, #7b5cff);
        border: none;
        color: #fff;
        border-radius: 25px;
        padding: 10px;
    }

    .btn-purple:hover {
        opacity: 0.9;
    }

    .google-btn {
        border-radius: 25px;
        background: #f1f1f1;
    }

    .switch {
        float: right;
    }
    </style>
</head>

<body>


    <div class="main-card ">

        <!-- LEFT IMAGE -->
        <div class="left-side">
            <div class="overlay">
                <h4>“Simple way to create your own resume ”</h4>
                <small>-Resume Creater</small>
            </div>
        </div>

        <!-- RIGHT FORM -->
        <div class="right-side">

            <h3 class="mb-2">Welcome back</h3>
            <p class="text-muted">Login to your account</p>

            @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif

            <form action="/login" method="post" id="loginForm">
                @csrf

                <label>Email:
                    <sup>
                        <i class="fa fa-asterisk mand_fld" aria-hidden="true"></i>
                    </sup>
                </label>
                <div class="mb-3">
                    <input type="email" name="email" id="lemail" class="form-control" placeholder="Email">
                    <small id="lemailError" class="text-danger"></small>
                </div>

                <label>Password:
                    <sup>
                        <i class="fa fa-asterisk mand_fld" aria-hidden="true"></i>
                    </sup>
                </label>
                <div class="mb-2">
                    <input type="password" name="password" id="lpassword" class="form-control" placeholder="Password">
                    <small id="lpasswordError" class="text-danger"></small>
                </div>

                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <a href="/forget" class="small text-primary">Forgot password?</a>

                    <!-- <div class="form-check form-switch switch">
                        <input class="form-check-input" type="checkbox">
                    </div> -->
                </div>

                <button class="btn btn-purple w-100 mb-3">Log in</button>

                <p class="text-center mt-3 small">
                    Don’t have an account? <a href="/registration">Sign up</a>
                </p>

            </form>

        </div>

    </div>

    <script src="{{ asset('js/login_reg.js') }}"></script>
</body>

</html>