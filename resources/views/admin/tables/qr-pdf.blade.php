<!DOCTYPE html>
<html>
<head>
    <title>QR Code - Table {{ $table->T_number }}</title>
    <style>
        body { text-align: center; padding-top: 50px; font-family: sans-serif; }
        .qr-container { padding: 20px; border: 2px solid #333; display: inline-block; border-radius: 10px; }
        .qr-image { width: 250px; height: 250px; }
    </style>
</head>
<body>
    <div class="qr-container">
        <h2>Table {{ $table->T_number }}</h2>
        
        <div class="mb-4">
            <img src="data:image/png;base64, {!! $qrImage !!}" class="qr-image" alt="QR Code">
        </div>
        
        <p>Scan to view the menu and order</p>
        <p><small>{{ $url }}</small></p>
    </div>
</body>
</html>
