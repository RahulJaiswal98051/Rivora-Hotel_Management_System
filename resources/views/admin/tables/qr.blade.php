<!DOCTYPE html>
<html>
<head>
    <title>QR Code - Table {{ $table->T_number }}</title>
    <style>
        body { text-align: center; padding-top: 50px; font-family: sans-serif; }
        .qr-container { padding: 20px; border: 2px solid #333; display: inline-block; border-radius: 10px; margin-top: 20px; }
        
        @media print {
            body { padding-top: 0; }
            .qr-container { border: none; padding: 0; margin: 0; display: block; }
            .print-btn { display: none !important; }
        }
    </style>
</head>
<body>
    <div class="qr-container">
        <h2>Table {{ $table->T_number }}</h2>
        
        <div class="mb-4">
            {!! QrCode::size(250)->generate($url) !!}
        </div>
        
        <p>Scan to view the menu and order</p>
        <p><small>{{ $url }}</small></p>
        
        <button onclick="window.print()" class="print-btn" style="margin-top:20px; padding: 10px 20px; cursor: pointer;">Print QR Code</button>
    </div>
    
    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
