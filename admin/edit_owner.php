<?php
include_once '../db.php';
include_once '../OwnerController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $unit = $_POST['unit'];
    $phone = $_POST['phone'];

    $ownerController = new OwnerController();
    $result = $ownerController->OwnerModify($name, $email, $password, $id, $unit, $phone);

    if ($result) {
        $message = empty($password) ? 
            'Owner information updated successfully' : 
            'Owner information updated successfully and password has been changed';
        header('Location: owner.php?msg=' . urlencode($message) . '&pwd_changed=' . (!empty($password) ? '1' : '0'));
        exit;
    } else {
        echo "Error updating owner.";
    }
} else {
    $id = $_GET['id'] ?? null;
    if (!$id) {
        die('Invalid owner ID.');
    }

    $ownerController = new OwnerController();
    $owner = $ownerController->GetOwnerById($id);

    if (!$owner) {
        die('Owner not found.');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Owner</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 32px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 
                        0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        h1 {
            font-size: 24px;
            color: #1a202c;
            margin-bottom: 32px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        h1 i {
            font-size: 24px;
            color: #4299e1;
        }

        .form-group {
            position: relative;
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #4a5568;
            font-size: 14px;
        }

        .form-control {
            height: 52px;
            padding: 0 16px 0 48px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            font-size: 16px;
            width: 100%;
            background-color: #f8fafc;
            line-height: 52px;
        }

        .form-control:focus {
            border-color: #4299e1;
            box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.1);
            background-color: #ffffff;
        }

        .form-group i {
            position: absolute;
            left: 16px;
            top: 42px;
            color: #94a3b8;
            font-size: 18px;
            transition: color 0.3s ease;
            pointer-events: none;
            z-index: 2;
        }

        .form-control:focus + i {
            color: #4299e1;
        }

        .form-text {
            margin-top: 6px;
            font-size: 13px;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .form-text i {
            position: static !important;
            font-size: 14px;
            top: auto !important;
            left: auto !important;
            transform: none !important;
        }

        .form-group i,
        .form-control {
            animation: none !important;
            transform: none !important;
        }

        /* Button styles */
        .btn {
            padding: 12px 24px;
            font-size: 15px;
            font-weight: 500;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }

        .btn i {
            font-size: 16px;
        }

        .btn-primary {
            background: #4299e1;
            border: none;
        }

        .btn-primary:hover {
            background: #3182ce;
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #edf2f7;
            border: none;
            color: #4a5568;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            transform: translateY(-1px);
        }

        /* Success message */
        .alert {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            border-radius: 8px;
            padding: 15px 20px;
        }

        .alert i {
            font-size: 18px;
        }

        /* Button group */
        .button-group {
            display: flex;
            gap: 12px;
            margin-top: 32px;
        }

        .modal-content {
            border-radius: 16px;
            border: none;
        }

        .modal-header {
            border-bottom: 1px solid #e2e8f0;
            padding: 1.5rem;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            border-top: 1px solid #e2e8f0;
            padding: 1.5rem;
        }

        .modal-title {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #1a202c;
        }

        .modal-title i {
            color: #eab308;
            font-size: 1.25rem;
        }

        .text-warning {
            color: #eab308 !important;
        }

        .modal .btn {
            padding: 0.5rem 1rem;
        }

        .close {
            font-size: 1.5rem;
            opacity: 0.5;
            transition: opacity 0.2s;
        }

        .close:hover {
            opacity: 0.75;
        }

        .alert-warning {
            background-color: #fff8e1;
            border-color: #ffd54f;
            color: #f57c00;
        }

        .alert-warning i {
            color: #f57c00;
        }

        /* Animation for password change alert */
        @keyframes highlightAlert {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }

        .alert[data-pwd-changed="true"] {
            animation: highlightAlert 0.5s ease-in-out;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>
            <i class="fas fa-user-edit"></i>
            Edit Owner
        </h1>

        <?php if (isset($_GET['msg'])): ?>
            <div class="alert <?= isset($_GET['pwd_changed']) && $_GET['pwd_changed'] === '1' ? 'alert-warning' : 'alert-success' ?>">
                <i class="fas <?= isset($_GET['pwd_changed']) && $_GET['pwd_changed'] === '1' ? 'fa-key' : 'fa-check-circle' ?>"></i>
                <?php echo htmlspecialchars($_GET['msg']); ?>
            </div>
        <?php endif; ?>

        <form action="edit_owner.php" method="POST">
            <input type="hidden" name="id" value="<?= $owner['id'] ?>">
            
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" 
                       name="name" 
                       id="name" 
                       class="form-control" 
                       value="<?= htmlspecialchars($owner['name']) ?>" 
                       required>
                <i class="fas fa-user"></i>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" 
                       name="email" 
                       id="email" 
                       class="form-control" 
                       value="<?= htmlspecialchars($owner['email']) ?>" 
                       required>
                <i class="fas fa-envelope"></i>
            </div>

            <div class="form-group password-group">
                <label for="password">Password</label>
                <input type="password" 
                       name="password" 
                       id="password" 
                       class="form-control">
                <i class="fas fa-lock"></i>
                <small class="form-text text-muted">
                    <i class="fas fa-info-circle"></i>
                    Leave blank to keep the current password
                </small>
            </div>

            <div class="form-group">
                <label for="unit">Unit</label>
                <input type="text" 
                       name="unit" 
                       id="unit" 
                       class="form-control" 
                       value="<?= htmlspecialchars($owner['unit']) ?>" 
                       required>
                <i class="fas fa-home"></i>
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input type="text" 
                       name="phone" 
                       id="phone" 
                       class="form-control" 
                       value="<?= htmlspecialchars($owner['phone']) ?>" 
                       required>
                <i class="fas fa-phone"></i>
            </div>

            <div class="button-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Save Changes
                </button>
                <a href="owner.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i>
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <div class="modal fade" id="passwordConfirmModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-shield-alt text-warning"></i>
                        Confirm Password Change
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to change the password for this owner?</p>
                    <p class="text-muted small">
                        <i class="fas fa-info-circle"></i>
                        This action cannot be undone.
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i>
                        Cancel
                    </button>
                    <button type="button" class="btn btn-primary" id="confirmPasswordChange">
                        <i class="fas fa-check"></i>
                        Yes, Change Password
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            let formSubmitting = false;
            const form = $('form');
            const passwordInput = $('#password');

            // Enhanced success message handling
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('pwd_changed') === '1') {
                $('.alert').attr('data-pwd-changed', 'true');
                // Keep password change alert visible longer
                setTimeout(function() {
                    $('.alert').fadeOut('slow');
                }, 5000); // 5 seconds for password change notification
            } else {
                // Normal alert fade out
                setTimeout(function() {
                    $('.alert').fadeOut('slow');
                }, 3000);
            }

            // Success message fade out
            setTimeout(function() {
                $('.alert').fadeOut('slow');
            }, 3000);

            // Handle form submission
            form.on('submit', function(e) {
                if (formSubmitting) {
                    return true; // Allow form submission if already confirmed
                }

                const password = passwordInput.val().trim();
                if (password) {
                    e.preventDefault(); // Prevent form submission
                    $('#passwordConfirmModal').modal('show');
                    return false;
                }
                return true; // Allow form submission if no password entered
            });

            // Handle confirmation
            $('#confirmPasswordChange').on('click', function() {
                formSubmitting = true;
                $('#passwordConfirmModal').modal('hide');
                form.submit();
            });

            // Reset formSubmitting when modal is closed
            $('#passwordConfirmModal').on('hidden.bs.modal', function() {
                formSubmitting = false;
            });
        });
    </script>
</body>
</html>
