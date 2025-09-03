<?php
// Start output buffering
ob_start();

// Include necessary files
include_once('../db.php');
include_once('../VisitorController.php');

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get visitor data
$owner_id = $_SESSION['owner_id'];
$Visitor = new VisitorController();
$result = $Visitor->getVisitors($owner_id);

// Include header after session check
include_once('header.php');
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
            --success: #22c55e;
            --warning: #eab308;
            --danger: #ef4444;
            --background: #f0f9ff;
            --text: #0f172a;
            --card: #ffffff;
            --border: rgba(14, 165, 233, 0.1);
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--background);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--text);
            overflow-x: hidden;
        }

        /* Animated Background */
        .wave-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: 
                linear-gradient(120deg, #0ea5e910 0%, #0284c710 100%),
                radial-gradient(circle at 50% 0%, rgba(14, 165, 233, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 100% 50%, rgba(2, 132, 199, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 50% 100%, rgba(3, 105, 161, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 0% 50%, rgba(14, 165, 233, 0.15) 0%, transparent 50%);
            overflow: hidden;
        }

        /* Animated Mesh Grid */
        .mesh-grid {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(to right, rgba(14, 165, 233, 0.05) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(14, 165, 233, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: meshMove 20s linear infinite;
        }

        @keyframes meshMove {
            0% {
                transform: translateX(0) translateY(0);
            }
            100% {
                transform: translateX(50px) translateY(50px);
            }
        }

        /* Animated Particles */
        .particles-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 3px;
            height: 3px;
            background: rgba(14, 165, 233, 0.3);
            border-radius: 50%;
            pointer-events: none;
            animation: particleFloat 20s infinite linear;
        }

        @keyframes particleFloat {
            0% {
                transform: translateY(0) translateX(0) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-1000px) translateX(100px) rotate(360deg);
                opacity: 0;
            }
        }

        /* Animated Gradient Orbs */
        .gradient-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(60px);
            opacity: 0.5;
            animation: orbFloat 15s infinite ease-in-out;
        }

        .orb-1 {
            width: 300px;
            height: 300px;
            background: radial-gradient(circle at center, rgba(14, 165, 233, 0.3), transparent 70%);
            top: -150px;
            right: -150px;
            animation-delay: 0s;
        }

        .orb-2 {
            width: 400px;
            height: 400px;
            background: radial-gradient(circle at center, rgba(2, 132, 199, 0.3), transparent 70%);
            bottom: -200px;
            left: -200px;
            animation-delay: -5s;
        }

        .orb-3 {
            width: 250px;
            height: 250px;
            background: radial-gradient(circle at center, rgba(3, 105, 161, 0.3), transparent 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            animation-delay: -10s;
        }

        @keyframes orbFloat {
            0%, 100% {
                transform: translate(0, 0) rotate(0deg);
            }
            25% {
                transform: translate(50px, 50px) rotate(90deg);
            }
            50% {
                transform: translate(0, 100px) rotate(180deg);
            }
            75% {
                transform: translate(-50px, 50px) rotate(270deg);
            }
        }

        /* Glass Effect Overlay */
        .glass-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                120deg,
                rgba(255, 255, 255, 0.1),
                rgba(255, 255, 255, 0.05)
            );
            backdrop-filter: blur(10px);
            z-index: -1;
        }

        /* Update existing styles */
        .dashboard-container {
            position: relative;
            z-index: 1;
            background: rgba(255, 255, 255, 0.01);
            backdrop-filter: blur(5px);
        }

        .stat-card, .visitors-section {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 2rem;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease-out forwards;
        }

        @keyframes fadeInUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .welcome-section {
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
        }

        .welcome-title {
            font-size: 2.5rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            font-weight: 800;
            opacity: 0;
            transform: translateY(-20px);
            animation: fadeInDown 0.8s ease-out forwards 0.2s;
        }

        .welcome-subtitle {
            color: var(--text);
            font-size: 1.2rem;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease-out forwards 0.4s;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--card);
            border-radius: 24px;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
            transform: scale(0.95);
            animation: scaleIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, 
                rgba(14, 165, 233, 0.1),
                rgba(2, 132, 199, 0.05)
            );
            clip-path: circle(0% at 100% 100%);
            transition: clip-path 0.5s ease-out;
        }

        .stat-card:hover::before {
            clip-path: circle(150% at 100% 100%);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(14, 165, 233, 0.15);
        }

        @keyframes scaleIn {
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .stat-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
            display: inline-block;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-10px); }
            60% { transform: translateY(-5px); }
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            position: relative;
        }

        .stat-label {
            color: var(--text);
            font-size: 1.1rem;
            font-weight: 500;
            opacity: 0.8;
        }

        .visitors-section {
            background: var(--card);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease-out forwards 0.6s;
            overflow: hidden;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border);
        }

        .section-title {
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--primary), var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .visitor-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 1rem;
        }

        .visitor-table th {
            padding: 1rem;
            text-align: left;
            color: var(--text);
            font-weight: 600;
            opacity: 0.8;
            position: relative;
        }

        .visitor-table th::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, var(--primary), transparent);
        }

        .visitor-table td {
            padding: 1.5rem 1rem;
            background: rgba(14, 165, 233, 0.02);
            position: relative;
        }

        .visitor-table tr td:first-child {
            border-top-left-radius: 12px;
            border-bottom-left-radius: 12px;
        }

        .visitor-table tr td:last-child {
            border-top-right-radius: 12px;
            border-bottom-right-radius: 12px;
        }

        .visitor-table tr {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            opacity: 0;
            transform: translateX(-20px);
            animation: slideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        @keyframes slideIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .visitor-table tr:hover {
            transform: scale(1.01);
        }

        .visitor-table tr:hover td {
            background: rgba(14, 165, 233, 0.05);
            box-shadow: 0 8px 20px rgba(14, 165, 233, 0.1);
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 999px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
        }

        .status-approved {
            background: rgba(34, 197, 94, 0.1);
            color: var(--success);
        }

        .status-approved:hover {
            background: rgba(34, 197, 94, 0.2);
            transform: translateY(-2px);
        }

        .action-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin: 0.25rem;
            position: relative;
            overflow: hidden;
        }

        .action-btn::before {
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

        .action-btn:hover::before {
            left: 100%;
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

        .empty-state {
            text-align: center;
            padding: 3rem;
            opacity: 0;
            animation: fadeIn 0.8s ease-out forwards;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 1.5rem;
            color: var(--text);
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: var(--text);
            opacity: 0.7;
        }

        @media (max-width: 1024px) {
            .dashboard-container {
                padding: 1.5rem;
            }

            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 1rem;
            }

            .welcome-title {
                font-size: 2rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .visitor-table {
                display: block;
                overflow-x: auto;
                white-space: nowrap;
            }

            .action-btn {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }
        }

        @media (max-width: 480px) {
            .welcome-title {
                font-size: 1.75rem;
            }

            .welcome-subtitle {
                font-size: 1rem;
            }

            .stat-card {
                padding: 1.5rem;
            }

            .stat-value {
                font-size: 2rem;
            }

            .visitors-section {
                padding: 1rem;
            }

            .section-title {
                font-size: 1.25rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation: none !important;
                transition: none !important;
            }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Animate stat cards on scroll
            const statCards = document.querySelectorAll('.stat-card');
            const visitorRows = document.querySelectorAll('.visitor-table tr');
            let delay = 0;

            const animateOnScroll = (entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animation = `scaleIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards ${delay}s`;
                        delay += 0.1;
                        observer.unobserve(entry.target);
                    }
                });
            };

            const observer = new IntersectionObserver(animateOnScroll, {
                threshold: 0.1
            });

            statCards.forEach(card => observer.observe(card));
            visitorRows.forEach(row => observer.observe(row));

            // Animate stat values
            const statValues = document.querySelectorAll('.stat-value');
            statValues.forEach(stat => {
                const finalValue = parseInt(stat.textContent);
                let currentValue = 0;
                const duration = 2000;
                const increment = finalValue / (duration / 16);

                const updateValue = () => {
                    if (currentValue < finalValue) {
                        currentValue = Math.min(currentValue + increment, finalValue);
                        stat.textContent = Math.round(currentValue);
                        requestAnimationFrame(updateValue);
                    }
                };

                updateValue();
            });

            // Add hover effect to table rows
            const rows = document.querySelectorAll('.visitor-table tr');
            rows.forEach(row => {
                row.addEventListener('mouseenter', () => {
                    row.style.transform = 'scale(1.01) translateX(5px)';
                    row.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)';
                });

                row.addEventListener('mouseleave', () => {
                    row.style.transform = 'scale(1) translateX(0)';
                });
            });

            // Add ripple effect to buttons
            const buttons = document.querySelectorAll('.action-btn');
            buttons.forEach(button => {
                button.addEventListener('click', (e) => {
                    const ripple = document.createElement('div');
                    ripple.classList.add('ripple');
                    button.appendChild(ripple);

                    const rect = button.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    ripple.style.left = `${x}px`;
                    ripple.style.top = `${y}px`;

                    setTimeout(() => ripple.remove(), 600);
                });
            });

            // Create particles
            const particlesContainer = document.querySelector('.particles-container');
            const particleCount = window.innerWidth < 768 ? 30 : 50;

            function createParticle() {
                const particle = document.createElement('div');
                particle.className = 'particle';
                
                // Random starting position
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = '100%';
                
                // Random size
                const size = Math.random() * 3 + 1;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                
                // Random animation duration
                const duration = Math.random() * 10 + 10;
                particle.style.animation = `particleFloat ${duration}s infinite linear`;
                
                particlesContainer.appendChild(particle);
                
                // Remove particle after animation
                setTimeout(() => {
                    particle.remove();
                    createParticle();
                }, duration * 1000);
            }

            // Create initial particles
            for (let i = 0; i < particleCount; i++) {
                setTimeout(() => {
                    createParticle();
                }, i * 200);
            }

            // Interactive background effect
            document.addEventListener('mousemove', (e) => {
                const orbs = document.querySelectorAll('.gradient-orb');
                const x = e.clientX / window.innerWidth;
                const y = e.clientY / window.innerHeight;

                orbs.forEach((orb, index) => {
                    const speed = index + 1;
                    const translateX = (x - 0.5) * 50 * speed;
                    const translateY = (y - 0.5) * 50 * speed;
                    orb.style.transform = `translate(${translateX}px, ${translateY}px)`;
                });

                // Mesh grid parallax
                const meshGrid = document.querySelector('.mesh-grid');
                const meshX = (x - 0.5) * 20;
                const meshY = (y - 0.5) * 20;
                meshGrid.style.transform = `translate(${meshX}px, ${meshY}px)`;
            });
        });
    </script>
</head>
<body>
    <div class="wave-bg">
        <div class="mesh-grid"></div>
        <div class="particles-container"></div>
        <div class="gradient-orb orb-1"></div>
        <div class="gradient-orb orb-2"></div>
        <div class="gradient-orb orb-3"></div>
    </div>
    <div class="glass-overlay"></div>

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
