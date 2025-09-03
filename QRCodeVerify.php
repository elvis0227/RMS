<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Scanner</title>
    <script src="https://unpkg.com/html5-qrcode/html5-qrcode.min.js"></script>
    <style>
        #reader {
            width: 500px;
            margin: 0 auto;
            border: 1px solid #ccc;
        }
        #result {
            margin-top: 20px;
            text-align: center;
            font-size: 18px;
            color: green;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">QR Code Scanner</h2>
    <div id="reader"></div>
    <div id="result"></div>
    <div id="details"></div>

    <script>
        // 成功扫描后的处理函数
        function onScanSuccess(decodedText, decodedResult) {
            console.log("Scanned data:", decodedText);
            try {
                const parsedData = JSON.parse(decodedText);
                if (Array.isArray(parsedData)) {
                    window.location.href = `display.html?visitor_code=${encodeURIComponent(parsedData[0])}`;
                } else {
                    window.location.href = `display.html?visitor_code=${encodeURIComponent(parsedData.visitor_code)}`;
                }
            } catch (error) {
                console.error("Invalid QR Code:", decodedText);
                document.getElementById("result").innerText = "Invalid QR Code format";
            }
        }

        // 处理扫描错误
        function onScanError(errorMessage) {
            // 静默处理，不显示错误
        }

        // 发送扫描数据到后端验证
        function validateQRCode(scannedData) {
            try {
                const parsedData = JSON.parse(scannedData);
                const newcode = parsedData["visitor_code"];
                console.log("Extracted visitor code:", newcode);

                // 发送数据到后端
                fetch('validate.php', { 
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ scannedData: newcode }) // 发送 visitor_code
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        document.getElementById('result').innerText = 'QR Code Validated Successfully!';
                    } else {
                        document.getElementById('result').innerText = data.message;
                    }
                })
                .catch(error => {
                    console.error('Error validating QR code:', error);
                    document.getElementById('result').innerText = 'Error validating QR code. Please try again.';
                });

            } catch (error) {
                console.error("Invalid JSON format:", scannedData);
                document.getElementById("result").innerText = "Invalid QR Code format";
            }
        }

        // 初始化 QR Code 扫描器
        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", 
            { fps: 10, qrbox: 250 }, 
            false
        );

        // 渲染扫描器，仅在检测到二维码时才读取
        html5QrcodeScanner.render(validateQRCode, onScanError);
    </script>
</body>
</html>
