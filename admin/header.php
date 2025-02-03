<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #818cf8;
            --dark-color: #1e1b4b;
            --light-color: #f3f4f6;
            --accent-color: #f472b6;
        }

        .navbar {
            background: linear-gradient(135deg, var(--dark-color), var(--primary-color));
            padding: 1rem 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            animation: navbarFadeIn 0.5s ease-out;
        }

        @keyframes navbarFadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .navbar-brand {
            color: white !important;
            font-size: 1.5rem;
            font-weight: 600;
            position: relative;
            padding: 0.5rem 1rem;
            transition: all 0.3s ease;
        }

        .navbar-brand::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent-color);
            transition: width 0.3s ease;
        }

        .navbar-brand:hover::after {
            width: 100%;
        }

        .navbar-toggler {
            border: none;
            padding: 0.5rem;
            transition: transform 0.3s ease;
        }

        .navbar-toggler:focus {
            outline: none;
            box-shadow: none;
        }

        .navbar-toggler-icon {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' width='30' height='30' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(255, 255, 255, 0.8)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
        }

        .navbar-toggler:hover {
            transform: scale(1.1);
        }

        .nav-item {
            position: relative;
            margin: 0 0.5rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            padding: 0.5rem 1rem !important;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            transform: scale(0.8);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: -1;
        }

        .nav-link:hover {
            color: white !important;
            transform: translateY(-2px);
        }

        .nav-link:hover::before {
            transform: scale(1);
            opacity: 1;
        }

        .nav-item.active .nav-link {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
        }

        /* Logout Button Special Styling */
        .nav-link.logout {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 0.5rem 1.2rem !important;
            transition: all 0.3s ease;
        }

        .nav-link.logout:hover {
            background: var(--accent-color);
            color: white !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(244, 114, 182, 0.3);
        }

        /* Responsive Design */
        @media (max-width: 991px) {
            .navbar {
                padding: 1rem;
            }

            .navbar-collapse {
                background: linear-gradient(135deg, var(--dark-color), var(--primary-color));
                border-radius: 12px;
                margin-top: 1rem;
                padding: 1rem;
                animation: collapseIn 0.3s ease-out;
            }

            @keyframes collapseIn {
                from {
                    opacity: 0;
                    transform: translateY(-10px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .nav-item {
                margin: 0.5rem 0;
            }

            .nav-link {
                padding: 0.8rem 1rem !important;
            }

            .nav-link:hover {
                transform: translateX(5px);
            }
        }

        /* Active Link Indicator */
        .nav-item.active::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 5px;
            height: 5px;
            background: var(--accent-color);
            border-radius: 50%;
            transform: translateX(-50%);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(244, 114, 182, 0.4);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(244, 114, 182, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(244, 114, 182, 0);
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <a class="navbar-brand" href="#">
            <i class="fas fa-building mr-2"></i>
            Admin Portal
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'visitors.php') ? 'active' : ''; ?>">
                    <a class="nav-link" href="visitors.php">
                        <i class="fas fa-users mr-2"></i>Visitors List
                    </a>
                </li>
                <li class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'owner.php') ? 'active' : ''; ?>">
                    <a class="nav-link" href="owner.php">
                        <i class="fas fa-user-tie mr-2"></i>Owner List
                    </a>
                </li>
                <li class="nav-item <?php echo (basename($_SERVER['PHP_SELF']) == 'OwnerRegistration.php') ? 'active' : ''; ?>">
                    <a class="nav-link" href="OwnerRegistration.php">
                        <i class="fas fa-user-plus mr-2"></i>Owner Registration
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link logout" href="session_destory.php">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Add Bootstrap JS and dependencies -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

