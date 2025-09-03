<?php include('header.php')?>
<!DOCTYPE html>
<html lang="zh-TW">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code 掃描器 - 訪客管理系統</title>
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
            <h1><i class="fas fa-qrcode"></i> QR Code 掃描器</h1>
            <p>掃描訪客 QR Code 進行驗證</p>
        </div>

        <div class="scanner-section">
    <div id="reader"></div>
        </div>

        <div class="manual-input">
            <h3><i class="fas fa-keyboard"></i> 手動輸入</h3>
            <div class="input-group">
                <input type="text" id="manualCode" placeholder="請輸入訪客代碼..." maxlength="50">
                <button class="btn btn-primary" onclick="validateManualCode()">
                    <i class="fas fa-check"></i> 驗證
                </button>
            </div>
        </div>

        <div class="controls">
            <button class="btn btn-secondary" onclick="toggleScanner()" id="toggleBtn">
                <i class="fas fa-camera"></i> 開啟/關閉掃描器
            </button>
            <button class="btn btn-secondary" onclick="clearHistory()">
                <i class="fas fa-trash"></i> 清除歷史
            </button>
        </div>

        <div class="result-section result-default" id="resultSection">
            <div class="loading" id="loading">
                <div class="spinner"></div>
                <span>驗證中...</span>
            </div>
            <div id="result">請掃描 QR Code 或手動輸入訪客代碼</div>
        </div>

        <div class="history-section" id="historySection" style="display: none;">
            <h3><i class="fas fa-history"></i> 掃描歷史</h3>
            <div id="historyList"></div>
        </div>
    </div>

    <script>
        // 全局變量
        let html5QrcodeScanner = null;
        let isScannerActive = false;
        let scanHistory = JSON.parse(localStorage.getItem('scanHistory') || '[]');

        // 初始化頁面
        document.addEventListener('DOMContentLoaded', function() {
            initializeScanner();
            loadHistory();
            setupEventListeners();
        });

        // 設置事件監聽器
        function setupEventListeners() {
            // 手動輸入框 Enter 鍵支持
            document.getElementById('manualCode').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    validateManualCode();
                }
            });

            // 手動輸入框實時驗證
            document.getElementById('manualCode').addEventListener('input', function(e) {
                const value = e.target.value.trim();
                if (value.length > 0) {
                    e.target.style.borderColor = '#667eea';
                } else {
                    e.target.style.borderColor = '#e9ecef';
                }
            });
        }

        // 初始化掃描器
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
                console.error('掃描器初始化失敗:', error);
                showResult('掃描器初始化失敗，請檢查攝像頭權限', 'error');
            }
        }

        // 切換掃描器狀態
        function toggleScanner() {
            if (isScannerActive) {
                stopScanner();
            } else {
                startScanner();
            }
        }

        // 啟動掃描器
        function startScanner() {
            if (html5QrcodeScanner) {
                try {
                    html5QrcodeScanner.render(onScanSuccess, onScanError);
                    isScannerActive = true;
                    updateToggleButton();
                    showResult('掃描器已啟動，請將 QR Code 對準攝像頭', 'info');
                } catch (error) {
                    console.error('啟動掃描器失敗:', error);
                    showResult('啟動掃描器失敗，請檢查攝像頭權限', 'error');
                }
            }
        }

        // 停止掃描器
        function stopScanner() {
            if (html5QrcodeScanner && isScannerActive) {
                try {
                    html5QrcodeScanner.clear();
                    isScannerActive = false;
                    updateToggleButton();
                    showResult('掃描器已停止', 'info');
                } catch (error) {
                    console.error('停止掃描器失敗:', error);
                }
            }
        }

        // 更新切換按鈕文字
        function updateToggleButton() {
            const btn = document.getElementById('toggleBtn');
            const icon = btn.querySelector('i');
            if (isScannerActive) {
                btn.innerHTML = '<i class="fas fa-stop"></i> 停止掃描器';
            } else {
                btn.innerHTML = '<i class="fas fa-camera"></i> 啟動掃描器';
            }
        }

        // 掃描成功處理函數
        function onScanSuccess(decodedText, decodedResult) {
            console.log("掃描到的數據:", decodedText);
            
            // 停止掃描器避免重複掃描
            stopScanner();
            
            // 顯示載入狀態
            showLoading(true);
            
            // 驗證掃描結果
            validateQRCode(decodedText, 'scan');
        }

        // 掃描錯誤處理函數
        function onScanError(errorMessage) {
            // 靜默處理，不顯示錯誤信息
            console.log('掃描錯誤:', errorMessage);
        }

        // 手動驗證代碼
        function validateManualCode() {
            const manualCode = document.getElementById('manualCode').value.trim();
            
            if (!manualCode) {
                showResult('請輸入訪客代碼', 'error');
                document.getElementById('manualCode').focus();
                return;
            }

            if (manualCode.length < 3) {
                showResult('訪客代碼長度不足', 'error');
                return;
            }

            showLoading(true);
            validateQRCode(manualCode, 'manual');
        }

        // 驗證 QR Code
        function validateQRCode(code, source = 'unknown') {
            try {
                let visitorCode = code;
                
                // 嘗試解析 JSON 格式的 QR Code
                try {
                    const parsedData = JSON.parse(code);
                    if (Array.isArray(parsedData)) {
                        visitorCode = parsedData[0];
                    } else if (parsedData.visitor_code) {
                        visitorCode = parsedData.visitor_code;
                    }
                } catch (jsonError) {
                    // 如果不是 JSON 格式，直接使用原始代碼
                    visitorCode = code;
                }

                console.log("提取的訪客代碼:", visitorCode);

                // 發送數據到後端驗證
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
                        showResult(`✅ 驗證成功！訪客：${data.visitor.name}`, 'success');
                        addToHistory(visitorCode, 'success', data.visitor.name, source);
                        
                        // 3秒後跳轉到顯示頁面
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
                    console.error('驗證 QR Code 時發生錯誤:', error);
                    showResult('❌ 驗證失敗，請檢查網路連接或稍後再試', 'error');
                    addToHistory(code, 'error', '網路錯誤', source);
                });

            } catch (error) {
                showLoading(false);
                console.error("處理 QR Code 時發生錯誤:", error);
                showResult('❌ 無效的 QR Code 格式', 'error');
                addToHistory(code, 'error', '格式錯誤', source);
            }
        }

        // 顯示結果
        function showResult(message, type = 'default') {
            const resultSection = document.getElementById('resultSection');
            const resultDiv = document.getElementById('result');
            
            // 移除所有狀態類
            resultSection.className = 'result-section';
            
            // 添加對應的狀態類
            resultSection.classList.add(`result-${type}`);
            
            // 設置消息
            resultDiv.textContent = message;
            
            // 如果是錯誤或成功消息，3秒後恢復默認狀態
            if (type === 'error' || type === 'success') {
                setTimeout(() => {
                    resultSection.className = 'result-section result-default';
                    resultDiv.textContent = '請掃描 QR Code 或手動輸入訪客代碼';
                }, 5000);
            }
        }

        // 顯示/隱藏載入狀態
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

        // 添加到歷史記錄
        function addToHistory(code, status, message, source) {
            const historyItem = {
                code: code,
                status: status,
                message: message,
                source: source,
                timestamp: new Date().toLocaleString('zh-TW')
            };
            
            scanHistory.unshift(historyItem);
            
            // 限制歷史記錄數量
            if (scanHistory.length > 20) {
                scanHistory = scanHistory.slice(0, 20);
            }
            
            // 保存到本地存儲
            localStorage.setItem('scanHistory', JSON.stringify(scanHistory));
            
            // 更新歷史顯示
            loadHistory();
        }

        // 載入歷史記錄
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
                        <small>來源: ${item.source === 'scan' ? '掃描' : '手動輸入'}</small>
                    </div>
                    <div class="history-time">${item.timestamp}</div>
                </div>
            `).join('');
        }

        // 清除歷史記錄
        function clearHistory() {
            if (confirm('確定要清除所有掃描歷史記錄嗎？')) {
                scanHistory = [];
                localStorage.removeItem('scanHistory');
                loadHistory();
                showResult('歷史記錄已清除', 'info');
            }
        }

        // 頁面卸載時停止掃描器
        window.addEventListener('beforeunload', function() {
            if (isScannerActive) {
                stopScanner();
            }
        });

        // 自動啟動掃描器
        setTimeout(() => {
            if (!isScannerActive) {
                startScanner();
            }
        }, 1000);
    </script>
</body>
</html>
