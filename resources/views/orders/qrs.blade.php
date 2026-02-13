<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hoodie Pickup Receipt</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap');

        :root {
            --bg-dark: #0f172a;
            --card-bg: rgba(30, 41, 59, 0.85);
            --accent-primary: #6366f1;
            --accent-secondary: #a855f7;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-dark);
            background-image:
                radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.2) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(168, 85, 247, 0.2) 0px, transparent 50%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: var(--text-main);
            padding: 20px;
        }

        .ticket-container {
            display: flex;
            background: var(--card-bg);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            width: 100%;
            max-width: 800px;
            /* Wider to accommodate ticket style */
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow:
                0 25px 50px -12px rgba(0, 0, 0, 0.6),
                0 0 0 1px rgba(255, 255, 255, 0.05) inset;
            overflow: hidden;
            position: relative;
            flex-direction: row;
            /* Horizontal layout */
        }

        /* Left Section: Details */
        .ticket-left {
            flex: 2;
            padding: 40px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-right: 2px dashed rgba(255, 255, 255, 0.15);
            /* Perforated line effect */
        }

        /* Right Section: QR */
        .ticket-right {
            flex: 1;
            background: rgba(0, 0, 0, 0.2);
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        /* Perforation circles */
        .ticket-left::after {
            content: '';
            position: absolute;
            top: -10px;
            right: -10px;
            width: 20px;
            height: 20px;
            background-color: var(--bg-dark);
            border-radius: 50%;
            box-shadow: inset -1px -1px 2px rgba(255, 255, 255, 0.1);
        }

        .ticket-left::before {
            content: '';
            position: absolute;
            bottom: -10px;
            right: -10px;
            width: 20px;
            height: 20px;
            background-color: var(--bg-dark);
            border-radius: 50%;
            box-shadow: inset -1px 1px 2px rgba(255, 255, 255, 0.1);
        }

        .brand-badge {
            background: linear-gradient(90deg, var(--accent-primary), var(--accent-secondary));
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: white;
            align-self: flex-start;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.4);
        }

        h1.recipient-name {
            font-size: 2.2rem;
            font-weight: 800;
            margin: 0 0 10px 0;
            background: linear-gradient(to right, #fff, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.1;
        }

        .order-meta {
            color: var(--accent-primary);
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
        }

        .detail-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 5px;
        }

        .detail-value {
            font-size: 1.25rem;
            font-weight: 600;
            color: #fff;
        }

        /* QR Section Styling */
        .qr-frame {
            background: #fff;
            padding: 12px;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.5);
            margin-bottom: 20px;
            max-width: 100%;
        }

        .qr-frame svg {
            display: block;
            width: 100%;
            height: auto;
            max-width: 160px;
        }

        .scan-instruction {
            text-align: center;
            font-size: 0.8rem;
            color: var(--text-muted);
            line-height: 1.4;
        }

        .mobile-number-display {
            margin-top: 10px;
            font-family: monospace;
            color: var(--text-main);
            font-size: 0.9rem;
            opacity: 0.8;
            letter-spacing: 1px;
        }

        /* Responsive design for mobile */
        @media (max-width: 768px) {
            .ticket-container {
                flex-direction: column;
                max-width: 400px;
            }

            .ticket-left {
                border-right: none;
                border-bottom: 2px dashed rgba(255, 255, 255, 0.15);
                padding: 30px;
            }

            .ticket-left::after {
                top: auto;
                bottom: -10px;
                right: -10px;
            }

            .ticket-left::before {
                top: auto;
                bottom: -10px;
                left: -10px;
                /* Move to left side for bottom border */
            }

            .ticket-right {
                padding: 30px;
            }

            h1.recipient-name {
                font-size: 1.8rem;
            }
        }

        @media print {
            body {
                background: #fff;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .ticket-container {
                box-shadow: none;
                border: 1px solid #000;
                background: #fff;
                color: #000;
            }

            .ticket-left {
                border-right: 2px dashed #ccc;
            }

            .brand-badge {
                background: #000;
                color: #fff;
            }

            h1.recipient-name {
                -webkit-text-fill-color: #000;
                color: #000;
                background: none;
            }

            .order-meta {
                color: #000;
            }

            .detail-value,
            .detail-label {
                color: #000;
            }

            .scan-instruction {
                color: #000;
            }

            .mobile-number-display {
                color: #000;
            }

            /* Hide perforation holes on print if needed, or keep for style */
        }
    </style>
</head>

<body>
    <div class="ticket-container">

        <div class="ticket-left">
            <div class="brand-badge">Hoodie Pickup QR</div>
            <h1 class="recipient-name">{{ $order->full_name }}</h1>
            <div class="order-meta">#{{ $order->id }}</div>

            <div class="details-grid">
                <div class="detail-item">
                    <span class="detail-label">Item</span>
                    <span class="detail-value">{{ $order->hoodie->color }} / {{ $order->hoodie->size }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Mobile</span>
                    <span class="detail-value">{{ $order->mobile_number }}</span>
                </div>
                @if ($order->printed_name)
                    <div class="detail-item" style="grid-column: span 2; margin-top: 10px;">
                        <span class="detail-label">Printed Name</span>
                        <span class="detail-value"
                            style="color: var(--accent-secondary);">{{ $order->printed_name }}</span>
                    </div>
                @endif
            </div>
        </div>

        <div class="ticket-right">
            <div class="qr-frame">
                {!! QrCode::size(160)->encoding('UTF-8')->generate($order->id . '|' . $order->full_name . '|' . $order->mobile_number) !!}
            </div>
            <div class="scan-instruction">
                Scan to collect<br>
                <div class="mobile-number-display">{{ $order->mobile_number }}</div>
            </div>
        </div>

    </div>
</body>

</html>
