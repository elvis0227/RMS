<?php

include_once('../VisitorController.php');

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $IC = $_POST['IC'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $visit_date = $_POST['visit_date'];
    $valid_days = $_POST['valid_days'];
    $owner_id = $_SESSION['owner_id'];

    $visitor_code = $name . '_' . date('Ymd', strtotime($visit_date));

    $status = 'approved';

    $visitorManagement = new VisitorController();

    if ($visitorManagement->ApplyVisitor($name, $IC, $email, $phone, $visitor_code, $visit_date, $status, $owner_id, $valid_days)) {
        $success = true;
    }else{
        $success = false;
    }

    //$sucess = '';
}


?>

<?php include('header.php')?>
<!DOCTYPE html>
<html>
<head>
    <title>Register New Visitor</title>
    <style>
        :root {
            --primary: #4f46e5;
            --primary-dark: #4338ca;
            --secondary: #818cf8;
            --success: #10b981;
            --background: #f8fafc;
            --text: #1e293b;
            --card: #ffffff;
            --error: #ef4444;
        }

        .page-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            padding: 3rem 1rem;
            position: relative;
            overflow: hidden;
        }

        /* Animated background elements */
        .bg-element {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            opacity: 0.5;
        }

        .bg-element-1 {
            background: var(--primary);
            width: 300px;
            height: 300px;
            top: -100px;
            right: -100px;
            animation: float 15s ease-in-out infinite;
        }

        .bg-element-2 {
            background: var(--secondary);
            width: 250px;
            height: 250px;
            bottom: -50px;
            left: -50px;
            animation: float 20s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(30px, 20px) rotate(10deg); }
        }

        .form-container {
            max-width: 900px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 1;
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: slideUp 0.6s ease-out;
        }

        .form-header {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .form-header::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            border-radius: 3px;
        }

        .form-title {
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .form-subtitle {
            color: #64748b;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 2rem;
            position: relative;
        }

        .form-label {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 0.75rem;
            display: block;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem 1rem 1rem 3rem;
            transition: all 0.3s ease;
            font-size: 1rem;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            background: white;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            transition: all 0.3s ease;
            font-size: 1.2rem;
        }

        .form-control:focus + .input-icon {
            color: var(--primary);
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            margin-bottom: 1rem;
        }

        .btn-submit {
            width: 100%;
            padding: 1.2rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 2rem;
            position: relative;
            overflow: hidden;
        }

        .btn-submit::before {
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

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4);
        }

        .success-message {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            animation: slideIn 0.5s ease-out;
        }

        .success-icon {
            background: var(--success);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.2rem;
        }

        /* Form validation styles */
        .was-validated .form-control:invalid {
            border-color: var(--error);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23dc3545' viewBox='0 0 12 12'%3E%3Cpath d='M6 0a6 6 0 1 0 0 12A6 6 0 0 0 6 0zm1 9H5V7h2v2zm0-3H5V3h2v3z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 1rem;
        }

        @media (max-width: 768px) {
            .form-container {
                padding: 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .form-title {
                font-size: 2rem;
            }

            .btn-submit {
                padding: 1rem;
            }
        }

        /* Loading animation for form submission */
        .loading {
            position: relative;
            pointer-events: none;
        }

        .loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin: -10px 0 0 -10px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="page-container">
        <div class="bg-element bg-element-1"></div>
        <div class="bg-element bg-element-2"></div>
        
        <div class="form-container">
            <!-- Success message -->
            <?php if (!empty($success)): ?>
                <div class="success-message">
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>
                    <div>
                        <h4 class="mb-1">Registration Successful!</h4>
                        <p class="mb-0">The visitor has been registered and their QR code has been generated.</p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Form header -->
            <div class="form-header">
                <h1 class="form-title">Register New Visitor</h1>
                <p class="form-subtitle">Complete the form below to generate a visitor access pass</p>
            </div>

            <!-- Form -->
            <form action="visitors.php" method="POST" class="needs-validation" novalidate>
                <!-- Personal Information -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="name">Full Name</label>
                        <div class="input-wrapper">
                            <input type="text" class="form-control" id="name" name="name" required>
                            <i class="fas fa-user input-icon"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="IC">IC Number</label>
                        <div class="input-wrapper">
                            <input type="text" class="form-control" id="IC" name="IC" required>
                            <i class="fas fa-id-card input-icon"></i>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="email">Email Address</label>
                        <div class="input-wrapper">
                            <input type="email" class="form-control" id="email" name="email" required>
                            <i class="fas fa-envelope input-icon"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number</label>
                        <div class="input-wrapper">
                            <input type="tel" class="form-control" id="phone" name="phone" required>
                            <i class="fas fa-phone input-icon"></i>
                        </div>
                    </div>
                </div>

                <!-- Visit Details -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="visit_date">Visit Date</label>
                        <div class="input-wrapper">
                            <input type="date" class="form-control" id="visit_date" name="visit_date" 
                                   required min="<?php echo date('Y-m-d'); ?>">
                            <i class="fas fa-calendar input-icon"></i>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="valid_days">Validity Period (Days)</label>
                        <div class="input-wrapper">
                            <input type="number" class="form-control" id="valid_days" name="valid_days" 
                                   required min="1" max="365">
                            <i class="fas fa-clock input-icon"></i>
                        </div>
                    </div>
                </div>

                <input type="hidden" name="owner_id" value="<?php echo $_SESSION['owner_id']; ?>">

                <button type="submit" class="btn-submit">
                    <i class="fas fa-user-plus mr-2"></i>
                    Register Visitor
                </button>
            </form>
        </div>
    </div>

    <!-- Keep your existing scripts and add: -->
    <script>
        // Add loading state to button during form submission
        document.querySelector('form').addEventListener('submit', function(e) {
            if (this.checkValidity()) {
                const button = this.querySelector('.btn-submit');
                button.classList.add('loading');
            }
        });
    </script>
</body>
</html>

<?php include('../footer.php')?>