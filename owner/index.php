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
            --primary-color: #2563eb;
            --secondary-color: #3b82f6;
            --accent-color: #60a5fa;
            --background: #f8fafc;
            --text-color: #1e293b;
            --error-color: #ef4444;
            --success-color: #10b981;
            --card-bg: rgba(255, 255, 255, 0.9);
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            padding: 1rem;
            color: var(--text-color);
            position: relative;
            overflow: hidden;
        }

        /* Animated Background */
        .background-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }

        .wave {
            position: absolute;
            width: 200%;
            height: 200%;
            background: linear-gradient(45deg, 
                rgba(37, 99, 235, 0.1),
                rgba(59, 130, 246, 0.1),
                rgba(96, 165, 250, 0.1)
            );
            transform-origin: 50% 48%;
            border-radius: 43%;
            animation: drift 15000ms infinite linear;
            opacity: 0.3;
        }

        .wave-two {
            animation: drift 25000ms infinite linear;
            opacity: 0.1;
            background: linear-gradient(45deg,
                rgba(96, 165, 250, 0.1),
                rgba(37, 99, 235, 0.1),
                rgba(59, 130, 246, 0.1)
            );
        }

        @keyframes drift {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .login-container {
            width: 100%;
            max-width: 450px;
            position: relative;
            z-index: 1;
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

        .card {
            background: var(--card-bg);
            padding: 2.5rem;
            border-radius: 24px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            transform-style: preserve-3d;
            perspective: 1000px;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px) rotateX(5deg);
            box-shadow: 0 30px 50px rgba(0, 0, 0, 0.15);
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 2.5rem;
            transform: translateZ(30px);
        }

        .welcome-text h1 {
            color: var(--text-color);
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: titleGlow 2s ease-in-out infinite alternate;
        }

        @keyframes titleGlow {
            from { opacity: 0.8; }
            to { opacity: 1; text-shadow: 0 0 20px rgba(37, 99, 235, 0.5); }
        }

        .welcome-text p {
            color: var(--text-color);
            opacity: 0.8;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
            transform: translateZ(20px);
        }

        .form-control {
            width: 100%;
            height: 60px;
            background: rgba(255, 255, 255, 0.9);
            border: 2px solid rgba(203, 213, 225, 0.5);
            border-radius: 16px;
            padding: 0 1.5rem 0 3rem;
            font-size: 1rem;
            color: var(--text-color);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
            transform: scale(1.02);
        }

        .form-group i {
            position: absolute;
            left: 1.2rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-color);
            opacity: 0.5;
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }

        .form-control:focus + i {
            color: var(--primary-color);
            opacity: 1;
            transform: translateY(-50%) scale(1.1);
        }

        .btn-login {
            width: 100%;
            height: 60px;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 16px;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            transform: translateZ(10px);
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
                rgba(255, 255, 255, 0.3),
                transparent
            );
            transition: 0.5s;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            transform: translateY(-2px) translateZ(10px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
        }

        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border-left: 4px solid var(--error-color);
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: shake 0.5s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
            transform: translateZ(20px);
        }

        @keyframes shake {
            10%, 90% { transform: translateX(-1px) translateZ(20px); }
            20%, 80% { transform: translateX(2px) translateZ(20px); }
            30%, 50%, 70% { transform: translateX(-4px) translateZ(20px); }
            40%, 60% { transform: translateX(4px) translateZ(20px); }
        }

        /* Loading Animation */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .loading-overlay.show {
            opacity: 1;
            pointer-events: all;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 3px solid var(--primary-color);
            border-top: 3px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 640px) {
            .card {
                padding: 2rem;
                margin: 1rem;
            }

            .welcome-text h1 {
                font-size: 2rem;
            }

            .form-control {
                height: 54px;
            }

            .btn-login {
                height: 54px;
            }

        }

        @media (max-width: 480px) {
            .card {
                padding: 1.5rem;
            }

            .welcome-text h1 {
                font-size: 1.75rem;
            }

            .welcome-text p {
                font-size: 1rem;
            }
        }

        /* Dark Mode Support */
        @media (prefers-color-scheme: dark) {
            :root {
                --background: #0f172a;
                --text-color: #e2e8f0;
                --card-bg: rgba(30, 41, 59, 0.9);
            }

            body {
                background: linear-gradient(135deg, #1e293b, #0f172a);
            }

            .form-control {
                background: rgba(30, 41, 59, 0.8);
                border-color: rgba(148, 163, 184, 0.2);
                color: #e2e8f0;
            }

            .form-control:focus {
                background: rgba(30, 41, 59, 0.95);
            }

            .error-message {
                background: rgba(239, 68, 68, 0.2);
            }
        }
    </style>
</head>
<body>
    <div class="background-animation">
        <div class="wave"></div>
        <div class="wave wave-two"></div>
    </div>

    <div class="loading-overlay">
        <div class="loading-spinner"></div>
    </div>

    <div class="login-container">
        <div class="card">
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

            <form id="loginForm" action="index.php" method="post">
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
                    <span>Sign In</span>
                    <i class="fas fa-arrow-right ml-2"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loginForm = document.getElementById('loginForm');
            const card = document.querySelector('.card');
            const inputs = document.querySelectorAll('.form-control');
            const loadingOverlay = document.querySelector('.loading-overlay');

            // 3D Card Effect
            document.addEventListener('mousemove', (e) => {
                if (window.innerWidth > 768) {
                    const { left, top, width, height } = card.getBoundingClientRect();
                    const x = (e.clientX - left) / width;
                    const y = (e.clientY - top) / height;
                    
                    const tiltX = (y - 0.5) * 10;
                    const tiltY = (x - 0.5) * 10;
                    
                    card.style.transform = `
                        perspective(1000px)
                        rotateX(${-tiltX}deg)
                        rotateY(${tiltY}deg)
                        translateZ(10px)
                    `;
                }
            });

            card.addEventListener('mouseleave', () => {
                card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)';
            });

            // Input Animations
            inputs.forEach(input => {
                const formGroup = input.parentElement;
                
                input.addEventListener('focus', () => {
                    formGroup.style.transform = 'scale(1.02) translateZ(30px)';
                });

                input.addEventListener('blur', () => {
                    formGroup.style.transform = 'scale(1) translateZ(20px)';
                });

                // Validate on input
                input.addEventListener('input', () => {
                    if (input.value) {
                        input.classList.add('is-valid');
                    } else {
                        input.classList.remove('is-valid');
                    }
                });
            });

            // Form Submission Animation
            loginForm.addEventListener('submit', (e) => {
                e.preventDefault();
                
                // Show loading overlay
                loadingOverlay.classList.add('show');

                // Validate form
                const isValid = Array.from(inputs).every(input => input.value.trim() !== '');
                
                if (!isValid) {
                    loadingOverlay.classList.remove('show');
                    inputs.forEach(input => {
                        if (!input.value.trim()) {
                            input.classList.add('is-invalid');
                            input.parentElement.style.animation = 'shake 0.5s cubic-bezier(0.36, 0.07, 0.19, 0.97) both';
                            setTimeout(() => {
                                input.parentElement.style.animation = '';
                            }, 500);
                        }
                    });
                    return;
                }

                // Simulate loading (remove in production)
                setTimeout(() => {
                    loginForm.submit();
                }, 1500);
            });

            // Remove invalid state on focus
            inputs.forEach(input => {
                input.addEventListener('focus', () => {
                    input.classList.remove('is-invalid');
                });
            });

            // Optional: Add parallax effect to background waves
            document.addEventListener('mousemove', (e) => {
                const waves = document.querySelectorAll('.wave');
                const x = e.clientX / window.innerWidth;
                const y = e.clientY / window.innerHeight;

                waves.forEach((wave, index) => {
                    const speed = index + 1;
                    wave.style.transform = `
                        rotate(${index * 45}deg)
                        translate(${x * 10 * speed}px, ${y * 10 * speed}px)
                    `;
                });
            });
        });
    </script>
</body>
</html>
