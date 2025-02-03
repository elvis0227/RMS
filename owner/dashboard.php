<?php
include_once('../db.php');
include_once('header.php');
include_once('../VisitorController.php');

if (!isset($_SESSION['owner_id'])) {
    header('Location: index.php');
    exit;
}

$owner_id = $_SESSION['owner_id'];
$Visitor = new VisitorController();
$result = $Visitor->getVisitors($owner_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Visitor Portal</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0ea5e9;
            --secondary: #0284c7;
            --accent: #0369a1;
            --success: #059669;
            --warning: #d97706;
            --background: #f0f9ff;
            --text: #0f172a;
            --card: #ffffff;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--background);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: var(--text);
        }

        .wave-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.7;
            background: 
                linear-gradient(45deg, #0ea5e930 0%, #0284c720 100%),
                url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 1440 320'%3E%3Cpath fill='%230ea5e9' fill-opacity='0.1' d='M0,128L48,144C96,160,192,192,288,186.7C384,181,480,139,576,149.3C672,160,768,224,864,229.3C960,235,1056,181,1152,149.3C1248,117,1344,107,1392,101.3L1440,96L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: bottom;
            background-size: 100% auto;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 3rem;
            animation: fadeInDown 0.8s ease-out;
        }

        .welcome-title {
            font-size: 2.5rem;
            color: var(--accent);
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .welcome-subtitle {
            color: var(--secondary);
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            max-width: 800px;
            margin: 0 auto 3rem auto;
            gap: 2rem;
        }

        .stat-card {
            background: var(--card);
            border-radius: 20px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid rgba(14, 165, 233, 0.1);
            animation: fadeInUp 0.8s ease-out;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(14, 165, 233, 0.1);
        }

        .stat-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 0.5rem;
        }

        .stat-label {
            color: var(--secondary);
            font-size: 1.1rem;
            font-weight: 500;
        }

        .visitors-section {
            background: var(--card);
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            animation: fadeInUp 1s ease-out;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(14, 165, 233, 0.1);
        }

        .section-title {
            font-size: 1.5rem;
            color: var(--accent);
            font-weight: 600;
        }

        .visitor-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 1rem;
        }

        .visitor-table th {
            padding: 1rem;
            text-align: left;
            color: var(--secondary);
            font-weight: 600;
            border-bottom: 2px solid rgba(14, 165, 233, 0.1);
        }

        .visitor-table td {
            padding: 1.5rem 1rem;
            background: rgba(14, 165, 233, 0.02);
            border-radius: 10px;
        }

        .visitor-table tr {
            transition: all 0.3s ease;
        }

        .visitor-table tr:hover td {
            background: rgba(14, 165, 233, 0.05);
            transform: scale(1.01);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-approved {
            background: rgba(5, 150, 105, 0.1);
            color: var(--success);
        }

        .action-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            margin: 0.25rem;
        }

        .btn-view {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
        }

        .btn-edit {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .btn-view:hover, .btn-edit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(14, 165, 233, 0.2);
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1rem;
            }

            .welcome-title {
                font-size: 2rem;
            }

            .stat-card {
                padding: 1.5rem;
            }

            .visitors-section {
                padding: 1rem;
            }

            .action-btn {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="wave-bg"></div>

    <div class="dashboard-container">
        <div class="welcome-section">
            <h1 class="welcome-title">Welcome to Your Visitor Portal</h1>
            <p class="welcome-subtitle">Manage your visitors with ease</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-users stat-icon"></i>
                <div class="stat-value"><?php echo $result ? $result->num_rows : '0'; ?></div>
                <div class="stat-label">Total Visitors</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-check stat-icon"></i>
                <div class="stat-value">
                    <?php 
                        $today = date('Y-m-d');
                        $todayVisitors = 0;
                        if ($result) {
                            mysqli_data_seek($result, 0);
                            while ($row = $result->fetch_assoc()) {
                                if ($row['visit_date'] === $today) $todayVisitors++;
                            }
                            mysqli_data_seek($result, 0);
                        }
                        echo $todayVisitors;
                    ?>
                </div>
                <div class="stat-label">Today's Visitors</div>
            </div>
        </div>

        <div class="visitors-section">
            <div class="section-header">
                <h2 class="section-title">Recent Visitors</h2>
            </div>

            <?php if ($result && $result->num_rows > 0): ?>
                <table class="visitor-table">
                    <thead>
                        <tr>
                            <th>Visitor</th>
                            <th>Visit Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td data-label="Visitor">
                                    <div style="font-weight: 500;"><?php echo htmlspecialchars($row['name']); ?></div>
                                </td>
                                <td data-label="Visit Date">
                                    <?php 
                                        $date = new DateTime($row['visit_date']);
                                        echo $date->format('d M Y');
                                    ?>
                                </td>
                                <td data-label="Status">
                                    <span class="status-badge status-approved">
                                        <i class="fas fa-check-circle"></i>
                                        <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                                    </span>
                                </td>
                                <td data-label="Actions">
                                    <a href="view_qrcode.php?visitor_id=<?php echo htmlspecialchars($row['id']); ?>" 
                                       class="action-btn btn-view">
                                        <i class="fas fa-qrcode"></i>
                                        QR Code
                                    </a>
                                    <a href="update_visitor_date.php?visitor_id=<?php echo htmlspecialchars($row['id']); ?>" 
                                       class="action-btn btn-edit">
                                        <i class="fas fa-edit"></i>
                                        Edit
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-user-friends"></i>
                    <h3>No Visitors Yet</h3>
                    <p>Your visitor list will appear here once you add visitors.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>

<?php include_once('../footer.php'); ?>
