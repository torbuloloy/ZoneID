<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Delegate ID - A7</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f3f4f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .id-card {
            width: 74mm;
            height: 105mm;
            background: white;
            border: 2px solid #1e40af; /* Clear blue border */
            border-radius: 8px;
            box-shadow: 0 0 0 4px #e0e7ff; /* subtle outer stroke for cutting space */
            padding: 16px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .header {
            text-align: center;
            font-size: 12pt;
            font-weight: 700;
            color: #1e40af;
            text-transform: uppercase;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        .info {
            font-size: 10pt;
            color: #1f2937;
            line-height: 1.5;
        }

        .info-row {
            display: flex;
            margin: 4px 0;
        }

        .label {
            width: 30%;
            font-weight: 600;
            color: #374151;
        }

        .value {
            width: 70%;
            text-align: right;
            font-weight: 500;
            color: #111827;
        }

        .footer-bar {
            height: 6px;
            width: 100%;
            background: linear-gradient(to right, #3b82f6, #8b5cf6);
            border-radius: 3px;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<div class="id-card">
    <div>
        <div class="header">SINUGDANAN 2025</div>

        <div class="info">
            <div class="info-row">
                <div class="label">ID</div>
                <div class="value">{{ str_pad($delegate->id, 4, '0', STR_PAD_LEFT) }}</div>
            </div>
            <div class="info-row">
                <div class="label">Name</div>
                <div class="value">{{ $delegate->last_name }}, {{ $delegate->first_name }} {{ $delegate->middle_name }}</div>
            </div>
            <div class="info-row">
                <div class="label">Church</div>
                <div class="value">{{ $delegate->church }}</div>
            </div>
            <div class="info-row">
                <div class="label">Circuit</div>
                <div class="value">{{ $delegate->circuit }}</div>
            </div>
        </div>
    </div>

    <div class="footer-bar"></div>
</div>

</body>
</html>
