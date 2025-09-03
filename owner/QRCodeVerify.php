<?php include('header.php')?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Scanner - Visitor Management System</title>
    <script src="https://unpkg.com/html5-qrcode/html5-qrcode.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            padding: 30px;
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #333;
            font-size: 2.5rem;
            margin-bottom: 10px;
            font-weight: 700;
        }

        .header p {
            color: #666;
            font-size: 1.1rem;
        }

        .scanner-section {
            margin-bottom: 30px;
        }

        #reader {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .manual-input {
            margin: 20px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 15px;
            border: 2px dashed #dee2e6;
        }

        .manual-input h3 {
            color: #495057;
            margin-bottom: 15px;
            font-size: 1.2rem;
        }

        .input-group {
            display: flex;
            gap: 10px;
            margin-bottom: 15px;
        }

        .input-group input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid #e9ecef;
            border-radius: 10px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .input-group input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .result-section {
            margin-top: 20px;
            padding: 20px;
            border-radius: 15px;
            min-height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .result-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
        }

        .result-error {
            background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);
            color: white;
        }

        .result-info {
            background: linear-gradient(135deg, #17a2b8 0%, #6f42c1 100%);
            color: white;
        }

        .result-default {
            background: #f8f9fa;
            color: #6c757d;
            border: 2px dashed #dee2e6;
        }

        #result {
            font-size: 1.1rem;
            font-weight: 600;
            text-align: center;
        }

        .loading {
            display: none;
            align-items: center;
            justify-content: center;
            gap: 10px;
            color: #667eea;
        }

        .spinner {
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .controls {
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .history-section {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 15px;
            text-align: left;
        }

        .history-section h3 {
            color: #495057;
            margin-bottom: 15px;
            text-align: center;
        }

        .history-item {
            padding: 10px 15px;
            background: white;
            border-radius: 10px;
            margin-bottom: 10px;
            border-left: 4px solid #667eea;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .history-item.success {
            border-left-color: #28a745;
        }

        .history-item.error {
            border-left-color: #dc3545;
        }

        .history-time {
            font-size: 0.9rem;
            color: #6c757d;
        }

        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 20px;
            }

            .header h1 {
                font-size: 2rem;
            }

            .input-group {
                flex-direction: column;
            }

            .controls {
                flex-direction: column;
                align-items: center;
            }

            .btn {
                width: 100%;
                max-width: 300px;
            }
        }

        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container fade-in">
        <div class="header">
            <h1><i class="fas fa-qrcode"></i> QR Code Scanner</h1>
            <p>Scan visitor QR Code for verification</p>
        </div>

        <div class="scanner-section">
    <div id="reader"></div>
        </div>

        <div class="manual-input">
            <h3><i class="fas fa-keyboard"></i> Manual Input</h3>
            <div class="input-group">
                <input type="text" id="manualCode" placeholder="Please enter visitor code..." maxlength="50">
                <button class="btn btn-primary" onclick="validateManualCode()">
                    <i class="fas fa-check"></i> Verify
                </button>
            </div>
        </div>

        <div class="controls">
            <button class="btn btn-secondary" onclick="toggleScanner()" id="toggleBtn">
                <i class="fas fa-camera"></i> Toggle Scanner
            </button>
            <button class="btn btn-secondary" onclick="clearHistory()">
                <i class="fas fa-trash"></i> Clear History
            </button>
        </div>

        <div class="result-section result-default" id="resultSection">
            <div class="loading" id="loading">
                <div class="spinner"></div>
                <span>Verifying...</span>
            </div>
            <div id="result">Please scan the QR Code or manually enter the visitor code</div>
        </div>

        <div class="history-section" id="historySection" style="display: none;">
            <h3><i class="fas fa-history"></i> Scan History</h3>
            <div id="historyList"></div>
        </div>
    </div>

    <script>
        // Global variables
        let html5QrcodeScanner = null;
        let isScannerActive = false;
        let scanHistory = JSON.parse(localStorage.getItem('scanHistory') || '[]');

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            initializeScanner();
            loadHistory();
            setupEventListeners();
        });

        // Set up event listeners
        function setupEventListeners() {
            document.getElementById('manualCode').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    validateManualCode();
                }
            });

            document.getElementById('manualCode').addEventListener('input', function(e) {
                const value = e.target.value.trim();
                if (value.length > 0) {
                    e.target.style.borderColor = '#667eea';
                } else {
                    e.target.style.borderColor = '#e9ecef';
                }
            });
        }

        // Initialize scanner
        function initializeScanner() {
            try {
                html5QrcodeScanner = new Html5QrcodeScanner(
                    "reader", 
                    { 
                        fps: 10, 
                        qrbox: { width: 250, height: 250 },
                        aspectRatio: 1.0,
                        supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
                    }, 
                    false
                );
                isScannerActive = true;
                updateToggleButton();
            } catch (error) {
                console.error('Failed to initialize scanner:', error);
                showResult('Failed to initialize scanner. Please check camera permissions.', 'error');
            }
        }

        // Toggle scanner state
        function toggleScanner() {
            if (isScannerActive) {
                stopScanner();
            } else {
                startScanner();
            }
        }

        // Start scanner
        function startScanner() {
            if (html5QrcodeScanner) {
                try {
                    html5QrcodeScanner.render(onScanSuccess, onScanError);
                    isScannerActive = true;
                    updateToggleButton();
                    showResult('Scanner started. Please point QR Code at the camera.', 'info');
                } catch (error) {
                    console.error('Failed to start scanner:', error);
                    showResult('Failed to start scanner. Please check camera permissions.', 'error');
                }
            }
        }

        // Stop scanner
        function stopScanner() {
            if (html5QrcodeScanner && isScannerActive) {
                try {
                    html5QrcodeScanner.clear();
                    isScannerActive = false;
                    updateToggleButton();
                    showResult('Scanner stopped', 'info');
                } catch (error) {
                    console.error('Failed to stop scanner:', error);
                }
            }
        }

        // Update toggle button text
        function updateToggleButton() {
            const btn = document.getElementById('toggleBtn');
            const icon = btn.querySelector('i');
            if (isScannerActive) {
                btn.innerHTML = '<i class="fas fa-stop"></i> Stop Scanner';
            } else {
                btn.innerHTML = '<i class="fas fa-camera"></i> Start Scanner';
            }
        }

        // On successful scan
        function onScanSuccess(decodedText, decodedResult) {
            console.log("Scanned data:", decodedText);
            stopScanner();
            showLoading(true);
            validateQRCode(decodedText, 'scan');
        }

        // On scan error
        function onScanError(errorMessage) {
            console.log('Scan error:', errorMessage);
        }

        // Validate manual input
        function validateManualCode() {
            const manualCode = document.getElementById('manualCode').value.trim();
            if (!manualCode) {
                showResult('Please enter a visitor code', 'error');
                document.getElementById('manualCode').focus();
                return;
            }
            if (manualCode.length < 3) {
                showResult('Visitor code is too short', 'error');
                return;
            }
            showLoading(true);
            validateQRCode(manualCode, 'manual');
        }

        // Validate QR Code
        function validateQRCode(code, source = 'unknown') {
            try {
                let visitorCode = code;

                try {
                    const parsedData = JSON.parse(code);
                    if (Array.isArray(parsedData)) {
                        visitorCode = parsedData[0];
                    } else if (parsedData.visitor_code) {
                        visitorCode = parsedData.visitor_code;
                    }
                } catch (jsonError) {
                    visitorCode = code;
                }

                console.log("Extracted visitor code:", visitorCode);

                fetch('validate.php', { 
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ scannedData: visitorCode })
                })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    showLoading(false);
                    
                    if (data.status === 'success') {
                        showResult(`✅ Verification successful! Visitor: ${data.visitor.name}`, 'success');
                        addToHistory(visitorCode, 'success', data.visitor.name, source);

                        setTimeout(() => {
                            window.location.href = `display.html?visitor_code=${encodeURIComponent(visitorCode)}`;
                        }, 3000);
                    } else {
                        showResult(`❌ ${data.message}`, 'error');
                        addToHistory(visitorCode, 'error', data.message, source);
                    }
                })
                .catch(error => {
                    showLoading(false);
                    console.error('Error verifying QR Code:', error);
                    showResult('❌ Verification failed. Please check your internet connection or try again later.', 'error');
                    addToHistory(code, 'error', 'Network error', source);
                });

            } catch (error) {
                showLoading(false);
                console.error("Error processing QR Code:", error);
                showResult('❌ Invalid QR Code format', 'error');
                addToHistory(code, 'error', 'Format error', source);
            }
        }

        // Show result
        function showResult(message, type = 'default') {
            const resultSection = document.getElementById('resultSection');
            const resultDiv = document.getElementById('result');
            resultSection.className = 'result-section';
            resultSection.classList.add(`result-${type}`);
            resultDiv.textContent = message;

            if (type === 'error' || type === 'success') {
                setTimeout(() => {
                    resultSection.className = 'result-section result-default';
                    resultDiv.textContent = 'Please scan the QR Code or manually enter the visitor code';
                }, 5000);
            }
        }

        // Show/hide loading state
        function showLoading(show) {
            const loading = document.getElementById('loading');
            const result = document.getElementById('result');

            if (show) {
                loading.style.display = 'flex';
                result.style.display = 'none';
            } else {
                loading.style.display = 'none';
                result.style.display = 'block';
            }
        }

        // Add to history
        function addToHistory(code, status, message, source) {
            const historyItem = {
                code: code,
                status: status,
                message: message,
                source: source,
                timestamp: new Date().toLocaleString('en-US')
            };

            scanHistory.unshift(historyItem);
            if (scanHistory.length > 20) {
                scanHistory = scanHistory.slice(0, 20);
            }

            localStorage.setItem('scanHistory', JSON.stringify(scanHistory));
            loadHistory();
        }

        // Load scan history
        function loadHistory() {
            const historySection = document.getElementById('historySection');
            const historyList = document.getElementById('historyList');

            if (scanHistory.length === 0) {
                historySection.style.display = 'none';
                return;
            }

            historySection.style.display = 'block';

            historyList.innerHTML = scanHistory.map(item => `
                <div class="history-item ${item.status}">
                    <div>
                        <strong>${item.code}</strong><br>
                        <small>${item.message}</small><br>
                        <small>Source: ${item.source === 'scan' ? 'Scan' : 'Manual Input'}</small>
                    </div>
                    <div class="history-time">${item.timestamp}</div>
                </div>
            `).join('');
        }

        // Clear scan history
        function clearHistory() {
            if (confirm('Are you sure you want to clear all scan history?')) {
                scanHistory = [];
                localStorage.removeItem('scanHistory');
                loadHistory();
                showResult('Scan history has been cleared', 'info');
            }
        }

        // Stop scanner on page unload
        window.addEventListener('beforeunload', function() {
            if (isScannerActive) {
                stopScanner();
            }
        });

        // Auto start scanner
        setTimeout(() => {
            if (!isScannerActive) {
                startScanner();
            }
        }, 1000);
    </script>
</body>
</html>