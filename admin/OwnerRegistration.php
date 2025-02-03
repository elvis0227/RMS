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
            --primary: #0f172a;
            --secondary: #334155;
            --accent: #3b82f6;
            --background: #ffffff;
            --surface: #f8fafc;
            --border: #e2e8f0;
            --text: #1e293b;
        }

        body {
            min-height: 100vh;
            background-color: var(--background);
            font-family: 'Inter', sans-serif;
        }

        .main-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 3rem 0;
            background: linear-gradient(to right, #f8fafc 0%, #ffffff 100%);
        }

        .registration-card {
            background: var(--background);
            border-radius: 20px;
            padding: 3.5rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
            position: relative;
            overflow: hidden;
        }

        .registration-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--accent);
        }

        .page-title {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 3rem;
            letter-spacing: -0.5px;
        }

        .form-group {
            position: relative;
            margin-bottom: 2rem;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.25rem;
            background: var(--surface);
            border: 2px solid var(--border);
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 500;
            color: var(--text);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--accent);
            background: var(--background);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
            outline: none;
        }

        .form-label {
            position: absolute;
            left: 1rem;
            top: 1rem;
            padding: 0 0.5rem;
            color: var(--secondary);
            font-weight: 500;
            transition: all 0.3s ease;
            pointer-events: none;
            background: var(--surface);
        }

        .form-control:focus ~ .form-label,
        .form-control:not(:placeholder-shown) ~ .form-label {
            top: -0.8rem;
            left: 0.8rem;
            font-size: 0.875rem;
            color: var(--accent);
            background: var(--background);
        }

        .input-icon {
            position: absolute;
            right: 1.25rem;
            top: 1.1rem;
            color: var(--secondary);
            transition: all 0.3s ease;
        }

        .form-control:focus ~ .input-icon {
            color: var(--accent);
        }

        .submit-btn {
            width: 100%;
            padding: 1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }

        .submit-btn:hover {
            background: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.15);
        }

        .success-alert {
            background: #10b981;
            color: white;
            border-radius: 12px;
            padding: 1.25rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideDown 0.5s ease forwards;
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        @keyframes slideDown {
            from { 
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Add loading animation */
        .success-alert::after {
            content: '';
            display: inline-block;
            width: 4px;
            height: 4px;
            border-radius: 50%;
            margin-left: 6px;
            animation: loading 1s infinite;
        }

        @keyframes loading {
            0%, 100% { content: '.'; }
            33% { content: '..'; }
            66% { content: '...'; }
        }

        .input-group {
            opacity: 0;
            transform: translateY(10px);
            animation: fadeInUp 0.5s ease forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-delay-1 { animation-delay: 0.1s; }
        .animate-delay-2 { animation-delay: 0.2s; }
        .animate-delay-3 { animation-delay: 0.3s; }
        .animate-delay-4 { animation-delay: 0.4s; }
        .animate-delay-5 { animation-delay: 0.5s; }

        @media (max-width: 768px) {
            .registration-card {
                padding: 2rem;
                margin: 1rem;
            }

            .page-title {
                font-size: 1.75rem;
                margin-bottom: 2rem;
            }
        }

        .form-control:invalid {
            border-color: #ef4444;
        }

        .form-control:invalid ~ .input-icon {
            color: #ef4444;
        }

        .invalid-feedback {
            display: none;
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        .form-control:invalid ~ .invalid-feedback {
            display: block;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="container">
            <?php if (!empty($success)): ?>
                <div class="success-alert animate__animated animate__fadeInDown">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Registration completed successfully! Redirecting...</span>
                </div>
            <?php endif; ?>

            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="registration-card">
                        <h1 class="page-title">Owner Registration</h1>
                        
                        <form action="OwnerRegistration.php" method="POST" class="needs-validation" novalidate>
                            <div class="form-group input-group animate-delay-1">
                                <input type="text" class="form-control" id="name" name="name" placeholder=" " required>
                                <label class="form-label" for="name">Full Name</label>
                                <i class="input-icon fas fa-user"></i>
                            </div>

                            <div class="form-group input-group animate-delay-2">
                                <input type="email" class="form-control" id="email" name="email" placeholder=" " required>
                                <label class="form-label" for="email">Email Address</label>
                                <i class="input-icon fas fa-envelope"></i>
                            </div>

                            <div class="form-group input-group animate-delay-3">
                                <input type="password" class="form-control" id="password" name="password" placeholder=" " required>
                                <label class="form-label" for="password">Password</label>
                                <i class="input-icon fas fa-lock"></i>
                            </div>

                            <div class="form-group input-group animate-delay-4">
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder=" " required>
                                <label class="form-label" for="phone">Phone Number</label>
                                <i class="input-icon fas fa-phone"></i>
                            </div>

                            <div class="form-group input-group animate-delay-5">
                                <input type="text" 
                                       class="form-control" 
                                       id="unit" 
                                       name="unit" 
                                       placeholder=" " 
                                       required>
                                <label class="form-label" for="unit">Unit Number</label>
                                <i class="input-icon fas fa-home"></i>
                                <div class="invalid-feedback">
                                    Please enter a valid unit number
                                </div>
                            </div>

                            <button type="submit" class="submit-btn">
                                Complete Registration
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add FontAwesome and Inter font -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script>
    // Disable form submission after successful registration
    <?php if (!empty($success)): ?>
        document.querySelector('form').onsubmit = function(e) {
            e.preventDefault();
        };
        // Optional: Disable all form inputs
        document.querySelectorAll('form input, form button').forEach(function(el) {
            el.disabled = true;
        });
    <?php endif; ?>
    </script>
</body>
</html>
<?php include_once('../footer.php'); ?>