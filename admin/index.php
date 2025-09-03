    <?php
    include_once '../AdminController.php';

    if ($_SERVER['REQUEST_METHOD'] == "POST") {
        $admin = $_POST['admin'];
        $password = $_POST['password'];

        $adminc = new AdminController();

        if ($adminc->login($admin,$password)) {
            $success = true;
            echo "<script>window.location.href='owner.php';</script>";
        }else{
            $success = false;
            echo "<script>alert('Login Failed');</script>";
        }

        //$sucess = '';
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #818cf8;
            --accent-color: #c7d2fe;
            --error-color: #ef4444;
            --success-color: #22c55e;
            --text-primary: #1f2937;
            --text-secondary: #6b7280;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f172a;
            font-family: 'Inter', sans-serif;
            position: relative;
            overflow: hidden;
        }

        .background-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }

        .animated-gradient {
            position: absolute;
            width: 200%;
            height: 200%;
            top: -50%;
            left: -50%;
            background: linear-gradient(
                45deg,
                #0ea5e9,
                #4f46e5,
                #7c3aed,
                #2563eb,
                #0ea5e9
            );
            background-size: 400% 400%;
            animation: gradientMove 15s ease infinite;
            opacity: 0.5;
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
                transform: rotate(0deg);
            }
            50% {
                background-position: 100% 50%;
                transform: rotate(180deg);
            }
            100% {
                background-position: 0% 50%;
                transform: rotate(360deg);
            }
        }

        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            pointer-events: none;
        }

        .glass-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(
                circle at center,
                rgba(255, 255, 255, 0.1) 0%,
                rgba(255, 255, 255, 0.05) 50%,
                rgba(255, 255, 255, 0) 100%
            );
            backdrop-filter: blur(100px);
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            margin: 20px;
            position: relative;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 40px;
            border-radius: 24px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .login-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .login-header {
            text-align: center;
            margin-bottom: 35px;
            animation: fadeIn 1s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .login-header h1 {
            font-size: 28px;
            color: white;
            font-weight: 700;
            margin: 20px 0 10px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .login-header p {
            color: rgba(255, 255, 255, 0.8);
            font-size: 16px;
            margin-bottom: 0;
        }

        .form-group {
            margin-bottom: 24px;
            position: relative;
            opacity: 0;
            transform: translateX(-20px);
        }

        .form-group.animate {
            animation: slideIn 0.5s ease forwards;
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .form-control {
            height: 56px;
            padding: 12px 20px 12px 48px;
            font-size: 16px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            transition: all 0.3s ease;
            width: 100%;
            color: white;
            background: rgba(255, 255, 255, 0.1);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.15);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .form-group i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
            font-size: 20px;
        }

        .form-control:focus + i {
            color: var(--primary-color);
            transform: translateY(-50%) scale(1.1);
        }

        .validation-message {
            position: absolute;
            bottom: -20px;
            left: 0;
            font-size: 12px;
            color: var(--error-color);
            opacity: 0;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        .validation-message.show {
            opacity: 1;
            transform: translateY(0);
        }

        .btn-login {
            height: 56px;
            font-size: 16px;
            font-weight: 600;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            width: 100%;
            border-radius: 16px;
            color: white;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(20px);
        }

        .btn-login.animate {
            animation: fadeInUp 0.5s ease forwards 0.6s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(79, 70, 229, 0.2);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid #ffffff;
            border-top: 2px solid transparent;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            position: absolute;
            left: 50%;
            top: 50%;
            margin: -10px 0 0 -10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        .btn-login.loading {
            color: transparent;
        }

        .btn-login.loading .spinner {
            display: block;
        }

        .success-animation {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .success-animation.show {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        .checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: var(--success-color);
            stroke-miterlimit: 10;
            box-shadow: 0 0 0 var(--success-color);
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
        }

        @keyframes fill {
            100% { box-shadow: 0 0 0 30px rgba(34, 197, 94, 0); }
        }

        @keyframes scale {
            0%, 100% { transform: none; }
            50% { transform: scale3d(1.1, 1.1, 1); }
        }

        .error-message {
            background-color: #fef2f2;
            color: var(--error-color);
            padding: 16px;
            border-radius: 16px;
            margin-bottom: 24px;
            font-size: 14px;
            border: 1px solid #fee2e2;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .error-message i {
            font-size: 20px;
        }

        .forgot-link {
            text-align: center;
            margin-top: 24px;
        }

        .forgot-link a {
            color: rgba(255, 255, 255, 0.7);
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .forgot-link a:hover {
            color: white;
        }

        .admin-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto;
            display: block;
        }

        .admin-logo path {
            fill: url(#logo-gradient);
        }

        @media (max-width: 576px) {
            .login-box {
                padding: 30px 20px;
                border-radius: 20px;
                margin: 0 15px;
            }

            .form-control, .btn-login {
                height: 52px;
            }

            .login-header h1 {
                font-size: 24px;
            }

            .login-header p {
                font-size: 14px;
            }

            .background-wrapper {
                display: none;
            }
        }

        @media (max-height: 600px) {
            .login-container {
                margin: 10px;
            }

            .login-box {
                padding: 20px;
            }

            .login-header {
                margin-bottom: 20px;
            }

            .form-group {
                margin-bottom: 16px;
            }
        }

        @media (prefers-color-scheme: dark) {
            body {
                background: #0f172a;
            }

            .login-box {
                background: rgba(255, 255, 255, 0.1);
            }

            .form-control {
                background: rgba(255, 255, 255, 0.1);
                border-color: rgba(255, 255, 255, 0.2);
                color: white;
            }

            .login-header h1, .login-header p {
                color: white;
            }

            .form-group i, .forgot-link a {
                color: rgba(255, 255, 255, 0.7);
            }
        }
    </style>
</head>
<body>
    <div class="background-wrapper">
        <div class="animated-gradient"></div>
        <div class="particles"></div>
        <div class="glass-overlay"></div>
    </div>

    <div class="success-animation">
        <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
            <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
            <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
        </svg>
    </div>

    <div class="login-container">
        <div class="login-box">
            <div class="glass-effect"></div>
            
            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <div class="login-header">
                <svg class="admin-logo" viewBox="0 0 80 80">
                    <defs>
                        <linearGradient id="logo-gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#4f46e5"/>
                            <stop offset="100%" style="stop-color:#818cf8"/>
                        </linearGradient>
                    </defs>
                    <path d="M40 8L12 20v24c0 19.8 12.8 38.3 28 44.5C55.2 82.3 68 63.8 68 44V20L40 8zm0 24c6.6 0 12 5.4 12 12s-5.4 12-12 12-12-5.4-12-12 5.4-12 12-12zm0 32c-8.8 0-16.4-4.4-21-11.1 4.6-3.9 10.5-6.9 21-6.9s16.4 3 21 6.9c-4.6 6.7-12.2 11.1-21 11.1z"/>
                </svg>
                <h1>Welcome Back</h1>
                <p>Please sign in to continue</p>
            </div>

            <form id="loginForm" action="index.php" method="post">
                <div class="form-group">
                    <input type="text" 
                           name="admin" 
                           class="form-control" 
                           placeholder="Username" 
                           required 
                           autocomplete="off">
                    <i class="fas fa-user"></i>
                    <div class="validation-message">Please enter your username</div>
                </div>

                <div class="form-group">
                    <input type="password" 
                           name="password" 
                           class="form-control" 
                           placeholder="Password" 
                           required>
                    <i class="fas fa-lock"></i>
                    <div class="validation-message">Please enter your password</div>
                </div>

                <button type="submit" class="btn btn-login">
                    <span class="btn-text">Sign In</span>
                    <div class="spinner"></div>
                </button>
            </form>

            <div class="forgot-link">
                <a href="#">Forgot your password?</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Animate form groups sequentially
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                setTimeout(() => {
                    group.classList.add('animate');
                }, 200 * (index + 1));
            });

            // Animate login button
            const loginButton = document.querySelector('.btn-login');
            loginButton.classList.add('animate');

            // Form validation and animation
            const loginForm = document.getElementById('loginForm');
            const inputs = loginForm.querySelectorAll('input');

            inputs.forEach(input => {
                input.addEventListener('focus', () => {
                    input.parentElement.classList.add('focused');
                });

                input.addEventListener('blur', () => {
                    input.parentElement.classList.remove('focused');
                    validateInput(input);
                });

                input.addEventListener('input', () => {
                    validateInput(input);
                });
            });

            function validateInput(input) {
                const validationMessage = input.parentElement.querySelector('.validation-message');
                if (!input.value) {
                    validationMessage.classList.add('show');
                } else {
                    validationMessage.classList.remove('show');
                }
            }

            // Handle form submission
            loginForm.addEventListener('submit', (e) => {
                e.preventDefault();
                
                // Validate all inputs
                let isValid = true;
                inputs.forEach(input => {
                    if (!input.value) {
                        isValid = false;
                        validateInput(input);
                    }
                });

                if (!isValid) return;

                // Show loading state
                const button = loginForm.querySelector('.btn-login');
                button.classList.add('loading');

                // Simulate loading (remove this in production)
                setTimeout(() => {
                    // Submit the form
                    loginForm.submit();
                }, 1500);
            });

            // Create particles
            const particlesContainer = document.querySelector('.particles');
            const particleCount = 50;
            
            for (let i = 0; i < particleCount; i++) {
                createParticle();
            }

            function createParticle() {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                // Random size between 2 and 6 pixels
                const size = Math.random() * 4 + 2;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                
                // Random position
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;
                
                // Random opacity
                particle.style.opacity = Math.random() * 0.5 + 0.2;
                
                // Add animation
                particle.style.animation = `
                    float ${Math.random() * 10 + 5}s linear infinite,
                    pulse ${Math.random() * 2 + 1}s ease-in-out infinite
                `;
                
                particlesContainer.appendChild(particle);
                
                // Remove and recreate particle after animation
                setTimeout(() => {
                    particle.remove();
                    createParticle();
                }, 15000);
            }

            // Add floating animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes float {
                    0% {
                        transform: translate(0, 0);
                    }
                    50% {
                        transform: translate(${Math.random() * 30}px, ${Math.random() * 30}px);
                    }
                    100% {
                        transform: translate(0, 0);
                    }
                }
                
                @keyframes pulse {
                    0%, 100% {
                        transform: scale(1);
                        opacity: 0.2;
                    }
                    50% {
                        transform: scale(1.5);
                        opacity: 0.5;
                    }
                }
            `;
            document.head.appendChild(style);

            // Interactive gradient movement
            const gradient = document.querySelector('.animated-gradient');
            document.addEventListener('mousemove', (e) => {
                const x = e.clientX / window.innerWidth;
                const y = e.clientY / window.innerHeight;
                
                gradient.style.transform = `translate(${-50 + x * 10}%, ${-50 + y * 10}%) rotate(${x * y * 360}deg)`;
            });

            // Handle successful login animation
            <?php if(isset($result) && $result): ?>
            setTimeout(() => {
                document.querySelector('.success-animation').classList.add('show');
            }, 300);
            <?php endif; ?>
        });

        // Add touch support for mobile devices
        if ('ontouchstart' in window) {
            document.querySelector('.login-box').addEventListener('touchstart', () => {
                document.querySelector('.login-box').style.transform = 'translateY(-5px)';
            });

            document.querySelector('.login-box').addEventListener('touchend', () => {
                document.querySelector('.login-box').style.transform = 'translateY(0)';
            });
        }
    </script>
</body>
</html>
