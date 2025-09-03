<?php

include_once('../OwnerController.php');

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    var_dump($_POST); // This will show us what's being submitted
    
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $unit = $_POST['unit'];

    $ownerController = new OwnerController();
    if ($ownerController->OwnerRegistation($name, $email, $password, $unit, $phone)) {
        $success = true;
        echo "<script>
            setTimeout(function() {
                window.location.href = 'owner.php?msg=" . urlencode('New owner has been registered successfully') . "';
            }, 1000);
        </script>";
    }else{
        $success = false;
    }
}

?>
<?php include_once('header.php'); ?>

<!DOCTYPE html>
<html>
<head>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --secondary: #0ea5e9;
            --accent: #06b6d4;
            --background: #f1f5f9;
            --surface: #ffffff;
            --surface-light: #f8fafc;
            --text: #1e293b;
            --text-secondary: #64748b;
            --success: #22c55e;
            --error: #ef4444;
            --warning: #f59e0b;
            --card-bg: rgba(255, 255, 255, 0.9);
            --label-blue: #4361ee;
            --label-red: #ef4444;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            font-family: 'Inter', sans-serif;
            color: var(--text);
            line-height: 1.6;
            margin: 0;
            overflow-x: hidden;
        }

        /* Animated Background */
        .background-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            background: 
                radial-gradient(circle at 0% 0%, rgba(79, 70, 229, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 100% 0%, rgba(14, 165, 233, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 100% 100%, rgba(6, 182, 212, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 0% 100%, rgba(79, 70, 229, 0.15) 0%, transparent 50%);
            filter: blur(80px);
            opacity: 0.7;
        }

        .stars {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: 1;
        }

        .star {
            position: absolute;
            background: white;
            border-radius: 50%;
            opacity: 0;
            animation: starAnimation 3s infinite;
        }

        @keyframes starAnimation {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1); opacity: 0.8; }
            100% { transform: scale(0); opacity: 0; }
        }

        .main-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            z-index: 2;
        }

        .registration-card {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 3rem;
            width: 100%;
            max-width: 500px;
            box-shadow: 
                0 25px 50px -12px rgba(0, 0, 0, 0.5),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            position: relative;
            overflow: hidden;
            transform: translateY(20px);
            opacity: 0;
            animation: cardEntrance 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        @keyframes cardEntrance {
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .registration-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(
                90deg,
                var(--primary) 0%,
                var(--secondary) 50%,
                var(--accent) 100%
            );
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 3.5rem;
            background: linear-gradient(
                135deg,
                var(--primary) 0%,
                var(--secondary) 50%,
                var(--accent) 100%
            );
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            position: relative;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 2px;
        }

        .form-group {
            position: relative;
            margin-bottom: 6rem;
            background: transparent;
        }

        .form-control {
            width: 100%;
            padding: 1.2rem 3.5rem;
            background: var(--surface);
            border: 2px solid #e2e8f0;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 500;
            color: var(--text);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-sizing: border-box;
            height: 3.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .form-control:focus {
            border-color: var(--label-blue);
            background: var(--surface);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: #94a3b8;
            opacity: 1;
        }

        .form-control.is-valid {
            border-color: var(--success);
            background-color: #f0fdf4;
        }

        .form-control.is-invalid {
            border-color: var(--error);
            background-color: #fef2f2;
        }

        .form-label {
            position: absolute;
            left: 3.5rem;
            top: 50%;
            transform: translateY(-50%);
            padding: 0 0.5rem;
            font-weight: 500;
            font-size: 1rem;
            transition: all 0.2s ease-in-out;
            pointer-events: none;
            color: #64748b;
            background: var(--surface);
            z-index: 2;
        }

        .form-control:focus ~ .form-label,
        .form-control:not(:placeholder-shown) ~ .form-label {
            top: -0.5rem;
            left: 1.5rem;
            font-size: 0.875rem;
            color: var(--label-blue);
            background: white;
            padding: 0 0.5rem;
            border-radius: 4px;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        }

        .input-icon {
            position: absolute;
            left: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: all 0.3s ease;
            font-size: 1.2rem;
            pointer-events: none;
            z-index: 2;
        }

        .form-control:focus ~ .input-icon {
            color: var(--label-blue);
        }

        .invalid-feedback {
            display: none;
            color: white;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            padding: 0.75rem 1rem;
            top: calc(100% + 1.25rem);
            left: 0;
            opacity: 1;
            transform: none;
            white-space: normal;
            width: 100%;
            line-height: 1.4;
            z-index: 2;
            background: var(--error);
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.2);
        }

        .form-control.is-invalid ~ .invalid-feedback {
            display: block;
        }

        .valid-feedback {
            display: none;
            right: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--success);
            font-size: 1.2rem;
        }

        .form-control.is-valid ~ .valid-feedback {
            display: block;
        }

        /* Password Strength Indicator */
        .password-strength {
            position: absolute;
            bottom: -2rem;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--surface-light);
            border-radius: 2px;
            overflow: hidden;
            z-index: 1;
        }

        .strength-bar {
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, var(--error), var(--warning), var(--success));
            transition: width 0.3s ease;
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(
                135deg,
                var(--primary) 0%,
                var(--secondary) 100%
            );
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            margin-top: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            height: 3.5rem;
        }

        .submit-btn i {
            font-size: 1.2rem;
        }

        .submit-btn::before {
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

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 
                0 20px 40px -15px rgba(79, 70, 229, 0.5),
                0 0 15px rgba(79, 70, 229, 0.3);
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .success-alert {
            background: var(--success);
            color: var(--text);
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            animation: slideInDown 0.5s ease forwards;
            position: fixed;
            top: 2rem;
            right: 2rem;
            z-index: 1000;
            box-shadow: 
                0 20px 40px -15px rgba(16, 185, 129, 0.5),
                0 0 15px rgba(16, 185, 129, 0.3);
            max-width: 400px;
            backdrop-filter: blur(10px);
        }

        /* Special handling for password group */
        .form-group:has(#password) {
            margin-bottom: 9rem;
        }

        .form-group:has(#password) .invalid-feedback {
            top: calc(100% + 3.5rem);
        }

        /* Responsive Styles */
        @media (max-width: 1200px) {
            .form-control {
                height: 3.5rem;
                padding: 1.2rem 3rem;
            }
        }

        @media (max-width: 992px) {
            .registration-card {
                padding: 2.5rem;
            }
        }

        @media (max-width: 768px) {
            .registration-card {
                padding: 2rem;
                margin: 1rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .form-control {
                height: 3.2rem;
                padding: 1rem 3rem 1rem 3.5rem;
            }

            .form-label {
                left: 3.5rem;
                font-size: 0.95rem;
            }

            .form-control:focus ~ .form-label,
            .form-control:not(:placeholder-shown) ~ .form-label {
                top: -0.5rem;
                left: 1.5rem;
                font-size: 0.85rem;
            }

            .input-icon {
                left: 1.25rem;
                font-size: 1.1rem;
            }

            .submit-btn {
                height: 3.2rem;
                font-size: 1rem;
            }

            .form-group {
                margin-bottom: 7rem;
            }

            .form-group:has(#password) {
                margin-bottom: 10rem;
            }
        }

        @media (max-width: 480px) {
            .registration-card {
                padding: 1.5rem;
            }

            .form-control {
                height: 3rem;
                padding: 0.8rem 3rem 0.8rem 3.2rem;
            }

            .form-label {
                left: 3.2rem;
                font-size: 0.9rem;
            }

            .form-control:focus ~ .form-label,
            .form-control:not(:placeholder-shown) ~ .form-label {
                top: -0.5rem;
                left: 1.2rem;
                font-size: 0.8rem;
            }

            .input-icon {
                left: 1rem;
                font-size: 1rem;
            }

            .form-group {
                margin-bottom: 8rem;
            }

            .form-group:has(#password) {
                margin-bottom: 11rem;
            }
        }

        @media (max-width: 360px) {
            .registration-card {
                padding: 1.2rem;
            }

            .page-title {
                font-size: 1.75rem;
            }

            .form-control {
                height: 2.8rem;
                padding: 0.7rem 2rem;
                font-size: 0.85rem;
            }

            .form-label {
                left: 2rem;
                font-size: 0.85rem;
            }

            .input-icon {
                left: 0.7rem;
                font-size: 0.9rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .star, .registration-card, .submit-btn::before {
                animation: none;
                transition: none;
            }
        }
    </style>
</head>
<body>
    <div class="background-animation"></div>
    <div class="stars"></div>

    <div class="main-container">
        <div class="registration-card">
            <?php if (!empty($success)): ?>
                <div class="success-alert">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <div>
                        <h4 style="margin: 0; font-weight: 600;">Registration Successful!</h4>
                        <p style="margin: 0.25rem 0 0; opacity: 0.9; font-size: 0.9rem;">
                            New owner has been registered successfully. Redirecting...
                        </p>
                    </div>
                </div>
            <?php endif; ?>

            <h1 class="page-title">Owner Registration</h1>
            
            <form action="OwnerRegistration.php" method="POST" class="needs-validation" novalidate>
                <div class="form-group">
                    <label class="form-label" for="name">Full Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder=" " required
                           pattern="[A-Za-z\s]+" title="Please enter a valid name (letters and spaces only)">
                    <i class="input-icon fas fa-user"></i>
                        <div class="invalid-feedback">Please enter a valid name</div>
                        <div class="valid-feedback">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder=" " required>
                    <i class="input-icon fas fa-envelope"></i>
                    <div class="invalid-feedback">Please enter a valid email address</div>
                    <div class="valid-feedback">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder=" " 
                           required minlength="8" 
                           pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                           title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters">
                    <i class="input-icon fas fa-lock"></i>
                    <div class="password-strength">
                        <div class="strength-bar"></div>
                    </div>
                    <div class="invalid-feedback">
                        Password must be at least 8 characters long and include uppercase, lowercase, and numbers
                    </div>
                    <div class="valid-feedback">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <input type="tel" class="form-control" id="phone" name="phone" placeholder=" " 
                           required pattern="[0-9]{10,}" title="Please enter a valid phone number">
                    <i class="input-icon fas fa-phone"></i>
                    <div class="invalid-feedback">Please enter a valid phone number</div>
                    <div class="valid-feedback">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="unit">Unit Number</label>
                    <input type="text" class="form-control" id="unit" name="unit" placeholder=" " 
                           required pattern="[A-Za-z0-9-]+" title="Please enter a valid unit number">
                    <i class="input-icon fas fa-home"></i>
                    <div class="invalid-feedback">Please enter a valid unit number</div>
                    <div class="valid-feedback">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    <i class="fas fa-user-plus"></i> Complete Registration
                </button>
            </form>
        </div>
    </div>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create animated stars
            const starsContainer = document.querySelector('.stars');
            for (let i = 0; i < 50; i++) {
                const star = document.createElement('div');
                star.className = 'star';
                star.style.width = Math.random() * 2 + 'px';
                star.style.height = star.style.width;
                star.style.left = Math.random() * 100 + '%';
                star.style.top = Math.random() * 100 + '%';
                star.style.animationDelay = Math.random() * 3 + 's';
                starsContainer.appendChild(star);
            }

            const form = document.querySelector('form');
            const submitBtn = document.querySelector('.submit-btn');
            const password = document.getElementById('password');
            const strengthBar = document.querySelector('.strength-bar');

            // Password strength indicator
            password.addEventListener('input', function() {
                let strength = 0;
                if (this.value.length >= 8) strength += 25;
                if (/[A-Z]/.test(this.value)) strength += 25;
                if (/[a-z]/.test(this.value)) strength += 25;
                if (/[0-9]/.test(this.value)) strength += 25;
                
                strengthBar.style.width = strength + '%';
                
                if (strength <= 25) {
                    strengthBar.style.background = 'var(--error)';
                } else if (strength <= 50) {
                    strengthBar.style.background = 'var(--warning)';
                } else {
                    strengthBar.style.background = 'var(--success)';
                }
            });

            // Form validation
            form.addEventListener('submit', function(event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    
                    const firstInvalid = form.querySelector(':invalid');
                    if (firstInvalid) {
                        firstInvalid.focus();
                    }
                } else {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> Registering...';
                }
                form.classList.add('was-validated');
            });

            // Input animations
            const inputs = form.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });

                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });

                input.addEventListener('input', function() {
                    if (this.checkValidity()) {
                        this.classList.remove('is-invalid');
                        this.classList.add('is-valid');
                    } else {
                        this.classList.remove('is-valid');
                        this.classList.add('is-invalid');
                    }
                });
            });
        });
    </script>
</body>
</html>
<?php include_once('../footer.php'); ?>