<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Develop Stock System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="ninja-removebg.png" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <link rel="stylesheet" href="assets/icheck-bootstrap.min.css">
    <link rel="stylesheet" href="assets/adminlte.min.css">
    <link href="https://fonts.googleapis.com/css?family=Kanit:400" rel="stylesheet">
</head>

<body class="hold-transition">
    <div class="login-box">
        <div class="login-logo">
            <img src="ninja-removebg.png" alt="Ninja Image">
            <h3><b>Develop Stock System 2024</b> </h3>
            <h3><b>Login</b></h3>
        </div>
        <div class="card">
            <div class="card-body login-card-body">
                <form action="check_login.php" method="post">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" name="mem_username" id="mem_username" placeholder="Username" autocomplete="off" >
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-user text-light"></span>
                            </div>
                        </div>
                    </div>

                    <div class="input-group mb-3">
                        <input type="password" class="form-control" name="mem_password" id="mem_password" placeholder="Password" >
                        <div class="input-group-append">
                            <div class="input-group-text">
                                <span class="fas fa-lock text-light"></span>
                            </div>
                        </div>
                    </div>

                    <div class="social-auth-links text-center mb-3">
                        <button type="submit" class="btn btn-dark btn-block">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="assets/jquery.min.js"></script>
    <script src="assets/bootstrap.bundle.min.js"></script>


    <style>
        .card{
            border-radius: 20px;
        }
        body {
            background-image: url("paper.gif");
            background-color: #fff;
            margin: 0;
            padding: 0;
            height: 100%;
            font-family: 'Kanit', sans-serif;
        }

        .hold-transition {
            background-color: #fff;
            background-color: gray;
            /* background-image: url("./p_img/bacground.jpg"); */
            background-repeat: no-repeat;
            background-size: cover;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .login-box {
            background-color: rgba(255, 255, 255, 0.8);
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .login-card-body {
            border: none;
            background-color: #7c5ac2; /* Deep Purple */
            padding: 20px;
            border-radius: 20px;
            color: white;
        }

        .login-logo img {
            width: 150px; /* Adjust size as needed */
            border-radius: 50%;
            border: 3px solid white; /* Add border for contrast */
        }

        .login-logo h3 {
            margin-top: 10px;
            font-size: 24px;
        }

        .login-logo h4 {
            margin-bottom: 20px;
            font-size: 18px;
        }

        .form-control {
            border: 1px solid #d2d6de; /* Light gray border */
        }

        .btn-dark {
            background-color: #4b367c; /* Dark Purple */
            color: white;
        }

        .btn-dark:hover {
            background-color: #59408a; /* Slightly lighter shade on hover */
        }   
    </style>
</body>

</html>
