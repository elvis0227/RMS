<?php
include_once '../AdminController.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $admin = $_POST['admin'];
    $password = $_POST['password'];

    $adminController = new AdminController();
    $result = $adminController->login($admin, $password);

    if($result){
        header('Location: owner.php');
        exit();
    }else{
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 400% 400%;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            animation: gradientBG 15s ease infinite;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .login-box {
            background: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 420px;
            backdrop-filter: blur(10px);
            position: relative;
            overflow: hidden;
        }

        .login-box::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent,
                rgba(255, 255, 255, 0.1),
                transparent
            );
            transform: rotate(45deg);
            animation: lightEffect 3s linear infinite;
        }

        @keyframes lightEffect {
            0% { transform: rotate(45deg) translateX(-100%); }
            100% { transform: rotate(45deg) translateX(100%); }
        }

        .login-header img {
            transform-style: preserve-3d;
            animation: logoFloat 6s ease-in-out infinite;
        }

        @keyframes logoFloat {
            0%, 100% { 
                transform: translateY(0) rotate(0deg); 
            }
            25% { 
                transform: translateY(-15px) rotate(5deg); 
            }
            75% { 
                transform: translateY(-15px) rotate(-5deg); 
            }
        }

        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .login-header img {
            width: 70px;
            height: 70px;
            margin-bottom: 20px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .login-header h1 {
            font-size: 28px;
            color: #2d3748;
            font-weight: 600;
            margin: 0;
            background: linear-gradient(45deg, #4299e1, #667eea);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 0.5px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
            overflow: hidden;
        }

        .form-control {
            height: 52px;
            padding: 10px 20px 10px 45px;
            font-size: 16px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            background-color: rgba(255, 255, 255, 0.9);
        }

        .form-control:focus {
            transform: scale(1.02);
            box-shadow: 0 0 15px rgba(35, 166, 213, 0.3);
        }

        .form-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            transition: all 0.3s ease;
            animation: iconPulse 2s ease-in-out infinite;
        }

        @keyframes iconPulse {
            0%, 100% { transform: translateY(-50%) scale(1); }
            50% { transform: translateY(-50%) scale(1.1); }
        }

        .form-control:focus + i {
            color: #4299e1;
        }

        .btn-login {
            height: 52px;
            font-size: 16px;
            font-weight: 600;
            background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
            background-size: 300% 300%;
            animation: gradientBtn 15s ease infinite;
            border: none;
            width: 100%;
            border-radius: 12px;
            color: #fff;
            transition: all 0.3s ease;
            margin-top: 10px;
            position: relative;
            overflow: hidden;
        }

        @keyframes gradientBtn {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .btn-login:hover {
            animation: btnHover 0.6s ease-in-out;
            transform: translateY(-3px);
        }

        @keyframes btnHover {
            0% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
            100% { transform: translateY(-3px); }
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .error-message {
            background-color: rgba(254, 215, 215, 0.9);
            color: #c53030;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 14px;
            border: 1px solid #feb2b2;
            display: flex;
            align-items: center;
            animation: errorAppear 0.5s ease-out, errorShake 0.5s ease-in-out 0.1s;
        }

        @keyframes errorAppear {
            from { 
                opacity: 0;
                transform: translateY(-20px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes errorShake {
            0%, 100% { transform: translateX(0); }
            20% { transform: translateX(-10px); }
            40% { transform: translateX(10px); }
            60% { transform: translateX(-7px); }
            80% { transform: translateX(7px); }
        }

        .error-message i {
            margin-right: 10px;
            font-size: 16px;
        }

        .forgot-link {
            text-align: center;
            margin-top: 25px;
        }

        .forgot-link a {
            color: #718096;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
            display: inline-block;
        }

        .forgot-link a:after {
            content: '';
            position: absolute;
            width: 0;
            height: 1px;
            bottom: -2px;
            left: 0;
            background-color: #4299e1;
            transition: all 0.3s ease;
        }

        .forgot-link a:hover {
            color: #4299e1;
            animation: linkWiggle 0.5s ease-in-out;
        }

        @keyframes linkWiggle {
            0%, 100% { transform: rotate(0); }
            25% { transform: rotate(-3deg); }
            75% { transform: rotate(3deg); }
        }

        .forgot-link a:hover:after {
            width: 100%;
        }

        @media (max-width: 576px) {
            .login-box {
                padding: 30px 20px;
                margin: 0 15px;
                border-radius: 15px;
            }

        }

        .admin-logo {
            animation: logoFloat 6s ease-in-out infinite;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
            margin-bottom: 25px;
        }

        .admin-logo path {
            transform-origin: center;
            transition: all 0.3s ease;
        }

        .admin-logo:hover path {
            filter: brightness(1.1);
            transform: scale(1.02);
        }

        @keyframes logoFloat {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            25% { transform: translateY(-6px) rotate(2deg); }
            75% { transform: translateY(-6px) rotate(-2deg); }
        }
    </style>
</head>
<body>
    <div class="login-box">
        <?php if (!empty($error)): ?>
            <div class="error-message">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="login-header">
            <svg class="admin-logo" width="70" height="70" viewBox="0 0 70 70">
                <defs>
                    <linearGradient id="logo-gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#4299e1"/>
                        <stop offset="100%" style="stop-color:#667eea"/>
                    </linearGradient>
                    <filter id="shadow">
                        <feDropShadow dx="0" dy="2" stdDeviation="2" flood-color="#4299e1" flood-opacity="0.3"/>
                    </filter>
                </defs>
                <!-- Shield Background -->
                <path d="M35 5L10 15v20c0 16.5 10.7 31.9 25 37.1 14.3-5.2 25-20.6 25-37.1V15L35 5z" 
                      fill="none" 
                      stroke="url(#logo-gradient)" 
                      stroke-width="2.5"/>
                
                <!-- Admin Icon -->
                <g transform="translate(20, 20)" filter="url(#shadow)">
                    <!-- Crown - adjusted for better symmetry -->
                    <path d="M15 9l-4-4-4 4-4-4v6h16V5l-4 4z" 
                          fill="url(#logo-gradient)" 
                          opacity="0.9"/>
                    <!-- Person -->
                    <path d="M15 12c-3.3 0-6 2.7-6 6s2.7 6 6 6 6-2.7 6-6-2.7-6-6-6zm0 2c2.2 0 4 1.8 4 4s-1.8 4-4 4-4-1.8-4-4 1.8-4 4-4z
                             M15 26c-4.7 0-8.7 2.9-10 7h20c-1.3-4.1-5.3-7-10-7z" 
                          fill="url(#logo-gradient)"/>
                </g>
            </svg>
            <h1>Admin Login</h1>
        </div>

        <form action="index.php" method="post">
            <div class="form-group">
                <input type="text" 
                       name="admin" 
                       class="form-control" 
                       placeholder="Username" 
                       required 
                       autocomplete="off">
                <i class="fas fa-user"></i>
                <div class="ripple"></div>
            </div>

            <div class="form-group">
                <input type="password" 
                       name="password" 
                       class="form-control" 
                       placeholder="Password" 
                       required>
                <i class="fas fa-lock"></i>
            </div>

            <button type="submit" class="btn btn-login">
                Login <i class="fas fa-arrow-right ml-2"></i>
            </button>
        </form>

        <div class="forgot-link">
            <a href="#">Forgot Password?</a>
        </div>
    </div>
</body>
</html>
