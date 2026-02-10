<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Fun Day Hoodie Receipt</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: #1e293b;
        }

        .ticket-container {
            background-color: #fff;
            width: 100%;
            max-width: 400px;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
            overflow: hidden;
            position: relative;
        }

        .header {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            padding: 30px 20px;
            text-align: center;
            color: white;
        }

        .header h1 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.025em;
        }

        .header p {
            margin: 5px 0 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .content {
            padding: 30px;
            text-align: center;
        }

        .qr-wrapper {
            background: #fff;
            padding: 15px;
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05);
            display: inline-block;
            margin-bottom: 20px;
        }

        .qr-wrapper svg {
            width: 180px;
            height: 180px;
            display: block;
        }

        .greeting {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 5px;
            color: #0f172a;
        }

        .message {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .details-box {
            background-color: #f1f5f9;
            border-radius: 12px;
            padding: 15px;
            text-align: left;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .detail-row:last-child {
            margin-bottom: 0;
        }

        .detail-label {
            color: #64748b;
        }

        .detail-value {
            font-weight: 600;
            color: #334155;
        }

        .footer {
            background-color: #f8fafc;
            padding: 15px;
            text-align: center;
            font-size: 0.8rem;
            color: #94a3b8;
            border-top: 1px dashed #cbd5e1;
        }

        .cut-line {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 10px;
            background: radial-gradient(circle, transparent 6px, #fff 7px) -13px -5px / 20px 20px repeat-x;
            transform: rotate(180deg);
        }

        @media print {
            @page {
                margin: 0;
                size: auto;
            }

            body {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                background-color: #fff;
            }

            .ticket-container {
                box-shadow: none;
                border: 1px solid #e2e8f0;
                max-width: 100%;
                width: 100%;
                margin: 0;
                border-radius: 0;
            }

            .cut-line {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="ticket-container">
        <div class="cut-line"></div>
        <div class="header">
            <h1>Fun Day BIS</h1>
            <p>Official Hoodie Receipt</p>
        </div>

        <div class="content">
            <div class="greeting">Hi, {{ $order->full_name }}!</div>
            <p class="message">
                We're so excited to give you your hoodie! Scan this QR code at the collection point to claim it.
            </p>

            <div class="qr-wrapper">
                {!! QrCode::size(180)->encoding('UTF-8')->generate($order->id . '|' . $order->full_name) !!}
            </div>

            <div class="details-box">
                <div class="detail-row">
                    <span class="detail-label">Order ID</span>
                    <span class="detail-value">#{{ $order->id }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Mobile</span>
                    <span class="detail-value">{{ $order->mobile_number }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Item</span>
                    <span class="detail-value">{{ $order->hoodie->color }} / {{ $order->hoodie->size }}</span>
                </div>
                @if ($order->printed_name)
                    <div class="detail-row">
                        <span class="detail-label">Print</span>
                        <span class="detail-value">{{ $order->printed_name }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="footer">
            Keep this file safe! Only one scan allowed.
        </div>
    </div>
</body>

</html>
