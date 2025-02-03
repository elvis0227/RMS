<?php
include_once('../VisitorController.php');

$visitorManagement = new VisitorController();

if (!isset($_GET['visitor_id'])) {
    header('Location: dashboard.php');
    exit();
}

$visitor_id = $_GET['visitor_id'];
$result = $visitorManagement->viewQRCode($visitor_id);

if (!$result || $result->num_rows === 0) {
    header('Location: dashboard.php');
    exit();
}

$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    try {
        $name = $_POST['name'] ?? '';
        $IC = $_POST['IC'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $visit_date = $_POST['visit_date'] ?? '';
        $valid_days = $_POST['valid_days'] ?? '';
        $visitor_id = $_GET['visitor_id'] ?? '';

        if (empty($name) || empty($IC) || empty($email) || empty($phone) || 
            empty($visit_date) || empty($valid_days) || empty($visitor_id)) {
            $error = "All fields are required";
        } else {
            $visitor_code = $name . '_' . date('Ymd', strtotime($visit_date));
            $status = 'approved';

            $result = $visitorManagement->UpdateVisitor(
                $name, 
                $IC, 
                $email, 
                $phone, 
                $visitor_code, 
                $visit_date, 
                $status, 
                $visitor_id, 
                $valid_days
            );

            if ($result) {
                $success = true;
            } else {
                $error = "Failed to update visitor";
            }
        }
    } catch (Exception $e) {
        error_log($e->getMessage());
    }
}
?>

<?php include('header.php')?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Visitor Details</title>
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #818cf8;
            --success-color: #10b981;
            --background-color: #f8fafc;
            --text-color: #1f2937;
            --border-color: #e2e8f0;
        }

        .page-container {
            min-height: 100vh;
            background: var(--background-color);
            padding: 2rem 1rem;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
        }

        .form-header {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .form-header h2 {
            color: var(--text-color);
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }

        .form-header p {
            color: #64748b;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-10px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-color);
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            outline: none;
        }

        .btn-container {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s ease;
            flex: 1;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            border: none;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2);
        }

        .btn-secondary {
            background: white;
            border: 2px solid var(--border-color);
            color: var(--text-color);
        }

        .btn-secondary:hover {
            background: var(--background-color);
        }

        /* Decorative elements */
        .decoration {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            opacity: 0.1;
            z-index: 0;
        }

        .decoration-1 {
            width: 200px;
            height: 200px;
            top: -100px;
            right: -100px;
            animation: float 6s ease-in-out infinite;
        }

        .decoration-2 {
            width: 150px;
            height: 150px;
            bottom: -75px;
            left: -75px;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            50% { transform: translate(10px, 15px) rotate(5deg); }
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .form-container {
                padding: 1.5rem;
            }

            .btn-container {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

        /* Success message styling */
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            animation: slideDown 0.5s ease-out;
        }

        @keyframes slideDown {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border-left: 4px solid var(--success-color);
            color: var(--success-color);
        }

        /* Add these new styles for the loading overlay */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            z-index: 1000;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .loading-overlay.active {
            display: flex;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 5px solid var(--border-color);
            border-top: 5px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        .loading-text {
            margin-top: 1rem;
            color: var(--text-color);
            font-size: 1.1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Success message animation */
        .success-message {
            display: none;
            text-align: center;
            padding: 1rem;
            background: rgba(16, 185, 129, 0.1);
            border-radius: 8px;
            margin-bottom: 1.5rem;
            color: var(--success-color);
            animation: fadeInUp 0.5s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <!-- Add loading overlay -->
    <div class="loading-overlay">
        <div class="spinner"></div>
        <div class="loading-text">Updating visitor information...</div>
    </div>

    <!-- Add success message container -->
    <div class="success-message">
        <i class="fas fa-check-circle"></i>
        Visitor information updated successfully! Redirecting...
    </div>

    <div class="page-container">
        <div class="form-container">
            <div class="decoration decoration-1"></div>
            <div class="decoration decoration-2"></div>

            <div class="form-header">
                <h2>Update Visitor Information</h2>
                <p>Modify the visitor details and access permissions</p>
            </div>

            <form action="update_visitor_date.php?visitor_id=<?php echo htmlspecialchars($visitor_id); ?>" method="POST">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Visitor Name</label>
                            <input type="text" class="form-control" name="name" 
                                   value="<?php echo htmlspecialchars($row['name']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">IC Number</label>
                            <input type="text" class="form-control" name="IC" 
                                   value="<?php echo htmlspecialchars($row['IC']); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" class="form-control" name="email" 
                                   value="<?php echo htmlspecialchars($row['email']); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Phone Number</label>
                            <input type="text" class="form-control" name="phone" 
                                   value="<?php echo htmlspecialchars($row['phone']); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Visit Date</label>
                            <input type="date" class="form-control" name="visit_date" 
                                   value="<?php echo htmlspecialchars($row['visit_date']); ?>"
                                   min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="form-label">Validity Period (Days)</label>
                            <input type="number" class="form-control" name="valid_days" 
                                   value="<?php echo htmlspecialchars($row['valid_days']); ?>" 
                                   min="1" max="365" required>
                        </div>
                    </div>
                </div>

                <div class="btn-container">
                    <button type="submit" class="btn btn-primary">
                        Update Visitor
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Add smooth transitions for form interactions
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.style.transform = 'translateY(-2px)';
            });

            input.addEventListener('blur', function() {
                this.parentElement.style.transform = 'translateY(0)';
            });
        });

        // Add form submission handling
        document.querySelector('form').addEventListener('submit', function(e) {
            e.preventDefault();
            const loadingOverlay = document.querySelector('.loading-overlay');
            const successMessage = document.querySelector('.success-message');
            
            // Show loading overlay
            loadingOverlay.classList.add('active');

            // Submit the form
            fetch(this.action, {
                method: 'POST',
                body: new FormData(this)
            })
            .then(response => response.text())
            .then(data => {
                // Hide loading overlay
                loadingOverlay.classList.remove('active');
                
                // Show success message
                successMessage.style.display = 'block';
                
                // Wait 1 second before redirecting
                setTimeout(() => {
                    window.location.href = 'dashboard.php?updated=1';
                }, 1000);
            })
            .catch(error => {
                // Hide loading overlay
                loadingOverlay.classList.remove('active');
                console.error('Error:', error);
            });
        });

        // If success flag is set (from PHP)
        <?php if (isset($success) && $success): ?>
        document.addEventListener('DOMContentLoaded', function() {
            const successMessage = document.querySelector('.success-message');
            successMessage.style.display = 'block';
            setTimeout(() => {
                window.location.href = 'dashboard.php?updated=1';
            }, 1000);
        });
        <?php endif; ?>
    </script>
</body>
</html>
<?php include('../footer.php')?>