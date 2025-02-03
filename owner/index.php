<?php
include_once '../OwnerController.php';

// Custom error handler
function handleError($message) {
    return "We couldn't sign you in. Please check your credentials and try again.";
}

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    try {
        $owner = $_POST['Owner'] ?? '';
        $password = $_POST['password'] ?? '';
        
        if(empty($owner) || empty($password)) {
            $error = "Please enter both email and password.";
        } else {
            $ownerController = new OwnerController();
            $result = $ownerController->OwnerLogin($owner, $password);
            
            if($result){
                header('Location: dashboard.php');
                exit();
            } else {
                $error = handleError("Invalid credentials");
            }
        }
    } catch (Exception $e) {
        // Log the error server-side (don't show to user)
        error_log($e->getMessage());
        $error = handleError("System error");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Portal | Welcome</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4b6584;      /* Muted blue */
            --secondary-color: #778ca3;     /* Soft gray-blue */
            --accent-color: #a5b1c2;        /* Light gray-blue */
            --background: #f5f6fa;          /* Very light gray */
            --text-color: #2f3542;          /* Dark gray */
            --error-color: #ee5253;         /* Soft red */
            --success-color: #10ac84;       /* Soft green */
        }

        body {
            min-height: 100vh;
            background-color: var(--background);
            background-image: 
                radial-gradient(#778ca3 0.5px, transparent 0.5px),
                radial-gradient(#778ca3 0.5px, var(--background) 0.5px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            padding: 2rem 1rem;
            color: var(--text-color);
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                135deg,
                rgba(255, 255, 255, 0.7),
                rgba(245, 246, 250, 0.8)
            );
            z-index: 0;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            background: rgba(255, 255, 255, 0.95);
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(75, 101, 132, 0.1);
            position: relative;
            overflow: hidden;
            animation: containerAppear 0.6s ease-out;
            backdrop-filter: blur(10px);
            z-index: 1;
        }

        @keyframes containerAppear {
            from { 
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 2rem;
            animation: welcomeText 0.6s ease-out 0.3s both;
        }

        @keyframes welcomeText {
            from { 
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-text h1 {
            color: var(--primary-color);
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .welcome-text p {
            color: var(--secondary-color);
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
            animation: formItems 0.6s ease-out 0.4s both;
        }

        @keyframes formItems {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .form-control {
            height: 52px;
            border: 2px solid #e8ecf1;
            border-radius: 12px;
            padding: 0.75rem 1rem 0.75rem 3rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
            color: var(--text-color);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 0 0 4px rgba(75, 101, 132, 0.1);
        }

        .form-group i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--secondary-color);
            transition: all 0.3s ease;
        }

        .form-control:focus + i {
            color: var(--primary-color);
        }

        .btn-login {
            width: 100%;
            height: 52px;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent
            );
            transition: 0.5s;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(75, 101, 132, 0.15);
        }

        .error-message {
            background: rgba(238, 82, 83, 0.1);
            color: var(--error-color);
            border-left: 4px solid var(--error-color);
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }

        .error-message i {
            margin-right: 0.5rem;
            font-size: 1.1rem;
        }

        .decoration {
            position: absolute;
            width: 200px;
            height: 200px;
            background: linear-gradient(45deg, 
                rgba(75, 101, 132, 0.1), 
                rgba(119, 140, 163, 0.1)
            );
            border-radius: 50%;
            z-index: 0;
        }

        .decoration-1 {
            top: -100px;
            right: -100px;
            animation: float 6s ease-in-out infinite;
        }

        .decoration-2 {
            bottom: -100px;
            left: -100px;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(10px, 10px) rotate(5deg); }
        }

        .form-content {
            position: relative;
            z-index: 1;
        }

        @media (max-width: 480px) {
            body {
                background-size: 15px 15px;
            }

            .login-container {
                padding: 2rem;
                margin: 1rem;
            }
        }

        /* Add smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Optional: Add a subtle animation to the background */
        @keyframes backgroundMove {
            0% { background-position: 0 0; }
            100% { background-position: 20px 20px; }
        }

        body {
            animation: backgroundMove 20s linear infinite;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="decoration decoration-1"></div>
        <div class="decoration decoration-2"></div>
        
        <div class="form-content">
            <div class="welcome-text">
                <h1>Welcome Back!</h1>
                <p>Please sign in to access your owner portal</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="error-message" role="alert">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <form action="index.php" method="post">
                <div class="form-group">
                    <input type="text" 
                           name="Owner" 
                           class="form-control" 
                           placeholder="Email or Phone Number"
                           required 
                           autocomplete="off">
                    <i class="fas fa-user"></i>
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
                    Sign In
                    <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
