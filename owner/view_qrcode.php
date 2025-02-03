<?php

include_once('../db.php');
include_once('header.php');
include_once('../VisitorController.php');

$visitor = new VisitorController();

$visitor_id = $_GET['visitor_id']; // Get the visitor_id from the URL

// Call the viewQRCode function to get the QR code data
$result = $visitor->viewQRCode($visitor_id);

// Fetch the result as an associative array
$row = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visitor Pass</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <style>
        :root {
            --primary: #4f46e5;
            --secondary: #818cf8;
            --accent: #c7d2fe;
            --success: #10b981;
            --background: #f8fafc;
            --text: #1e293b;
        }

        .page-container {
            min-height: 100vh;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            padding: 2rem 1rem;
            position: relative;
        }

        .qr-card {
            position: relative;
            max-width: 600px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 3rem;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            animation: slideUp 0.6s ease-out;
            overflow: hidden;
        }

        .qr-header {
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .qr-title {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 0.5rem;
            font-weight: 700;
        }

        .qr-subtitle {
            color: #64748b;
            font-size: 1.1rem;
        }

        .qr-image-container {
            position: relative;
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            padding: 3rem;
            border-radius: 20px;
            margin: 2rem 0;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .qr-image-container::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent,
                rgba(79, 70, 229, 0.03),
                transparent
            );
            animation: shine 3s linear infinite;
        }

        @keyframes shine {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(100%) rotate(45deg); }
        }

        .qr-image {
            max-width: 280px;
            height: auto;
            padding: 15px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            animation: pulseQR 2s infinite;
        }

        @keyframes pulseQR {
            0% { transform: scale(1); box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); }
            50% { transform: scale(1.02); box-shadow: 0 8px 20px rgba(79, 70, 229, 0.15); }
            100% { transform: scale(1); box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05); }
        }

        .qr-frame {
            position: absolute;
            width: 40px;
            height: 40px;
            border: 3px solid var(--primary);
            opacity: 0.5;
        }

        .qr-frame-tl { top: 20px; left: 20px; border-right: none; border-bottom: none; }
        .qr-frame-tr { top: 20px; right: 20px; border-left: none; border-bottom: none; }
        .qr-frame-bl { bottom: 20px; left: 20px; border-right: none; border-top: none; }
        .qr-frame-br { bottom: 20px; right: 20px; border-left: none; border-top: none; }

        .scan-line {
            position: absolute;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--primary), transparent);
            top: 50%;
            animation: scan 2s linear infinite;
        }

        @keyframes scan {
            0% { transform: translateY(-100px); opacity: 0; }
            50% { opacity: 1; }
            100% { transform: translateY(100px); opacity: 0; }
        }

        .visitor-details {
            background: linear-gradient(135deg, rgba(79, 70, 229, 0.03) 0%, rgba(129, 140, 248, 0.03) 100%);
            border-radius: 16px;
            padding: 2rem;
            margin: 2rem 0;
            border: 1px solid rgba(79, 70, 229, 0.1);
        }

        .detail-row {
            position: relative;
            overflow: hidden;
        }

        .detail-row::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: linear-gradient(90deg, 
                transparent,
                rgba(79, 70, 229, 0.1),
                transparent
            );
        }

        .detail-label {
            color: #64748b;
            font-weight: 500;
        }

        .detail-value {
            color: var(--text);
            font-weight: 600;
        }

        .download-btn {
            width: 100%;
            padding: 1rem 2rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .download-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3);
        }

        .download-btn i {
            font-size: 1.2rem;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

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

        @media (max-width: 768px) {
            .qr-card {
                padding: 1.5rem;
            }

            .qr-title {
                font-size: 1.75rem;
            }

            .detail-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .qr-image {
                max-width: 250px;
            }
        }
    </style>
</head>
<body>
    <div class="page-container">
        <div class="qr-card">
            <div class="qr-header">
                <h1 class="qr-title">Visitor Pass</h1>
                <p class="qr-subtitle">Scan the QR code below for access</p>
            </div>

            <?php if (isset($row['qr_code'])): ?>
                <div class="qr-image-container">
                    <div class="qr-frame qr-frame-tl"></div>
                    <div class="qr-frame qr-frame-tr"></div>
                    <div class="qr-frame qr-frame-bl"></div>
                    <div class="qr-frame qr-frame-br"></div>
                    <div class="scan-line"></div>
                    <img src="<?php echo htmlspecialchars($row['qr_code']); ?>" 
                         alt="Visitor QR Code" 
                         class="qr-image">
                </div>

                <div class="visitor-details">
                    <div class="detail-row">
                        <span class="detail-label">Visitor Name</span>
                        <span class="detail-value"><?php echo htmlspecialchars($row['name']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email Address</span>
                        <span class="detail-value"><?php echo htmlspecialchars($row['email']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Phone Number</span>
                        <span class="detail-value"><?php echo htmlspecialchars($row['phone']); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Visit Date</span>
                        <span class="detail-value">
                            <?php 
                                $date = new DateTime($row['visit_date']);
                                echo $date->format('d M Y');
                            ?>
                        </span>
                    </div>
                </div>

                <button id="downloadPdf" class="download-btn">
                    <i class="fas fa-download"></i>
                    Download Pass
                </button>
            <?php else: ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <p>QR Code not found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        document.getElementById('downloadPdf').addEventListener('click', function() {
            this.classList.add('loading');
            
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF();
            
            // Add content to PDF
            doc.setFontSize(20);
            doc.setTextColor(79, 70, 229);
            doc.text("Visitor Pass", 105, 20, { align: "center" });
            
            doc.setFontSize(12);
            doc.setTextColor(30, 41, 59);
            doc.text("Visitor Details:", 20, 40);
            
            doc.text("Name: <?php echo htmlspecialchars($row['name']); ?>", 20, 50);
            doc.text("Email: <?php echo htmlspecialchars($row['email']); ?>", 20, 60);
            doc.text("Phone: <?php echo htmlspecialchars($row['phone']); ?>", 20, 70);
            doc.text("Visit Date: <?php echo $date->format('d M Y'); ?>", 20, 80);

            // Add QR code
            const qrImage = document.querySelector('.qr-image');
            doc.addImage(qrImage.src, 'PNG', 70, 90, 70, 70);

            // Save PDF
            doc.save('visitor_pass.pdf');
            
            this.classList.remove('loading');
        });
    </script>
</body>
</html>
