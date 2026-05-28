<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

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

    @media (max-width: 768px) {
        body {
            height: auto;
            padding: 20px;
        }

        .main-card {
            flex-direction: column;
        }

        .left-side,
        .right-side {
            width: 100%;
        }
    }
    </style>
</head>

<body>

    <div class="main-card">

        <!-- LEFT IMAGE -->
        <div class="left-side">
            <div class="overlay">
                <h4>“Simple way to create your own resume”</h4>
                <small>- Resume Creator</small>
            </div>
        </div>

        <!-- RIGHT FORM -->
        <div class="right-side">

            <h3 class="mb-2">Reset Password</h3>
            <p class="text-muted">Enter your new password</p>

            <form>

                <div class="mb-3">
                    <input type="password" class="form-control" placeholder="New Password">
                </div>

                <div class="mb-3">
                    <input type="password" class="form-control" placeholder="Confirm Password">
                </div>

                <button class="btn btn-purple w-100 mb-3">
                    Update Password
                </button>

                <p class="text-center mt-3 small">
                    Back to <a href="/">Login</a>
                </p>

            </form>

        </div>

    </div>

</body>

</html>