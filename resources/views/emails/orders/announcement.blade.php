<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject }}</title>
    <!--[if mso]>
    <style type="text/css">
    body, table, td {font-family: Arial, Helvetica, sans-serif !important;}
    </style>
    <![endif]-->
</head>

<body
    style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Outfit', Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased;">
    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%"
        style="background-color: #f3f4f6; padding: 40px 0;">
        <tr>
            <td align="center">
                <!-- Main Ticket Container -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="600"
                    style="max-width: 600px; width: 100%; margin: 0 auto; background-color: #0f172a; border-radius: 24px; border: 1px solid rgba(255,255,255,0.1); overflow: hidden; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);">
                    <tr>
                        <!-- Left Section: Details -->
                        <td width="65%" valign="top"
                            style="padding: 40px; border-right: 2px dashed rgba(255,255,255,0.2); position: relative;">

                            <!-- Brand Badge -->
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td
                                        style="background-color: #1e293b; padding: 6px 14px; border-radius: 6px; color: #f8fafc; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; font-family: Helvetica, Arial, sans-serif; border: 1px solid rgba(255,255,255,0.1);">
                                        Hoodie Pickup QR
                                    </td>
                                </tr>
                            </table>

                            <!-- Title/Name -->
                            <h1
                                style="margin: 20px 0 5px 0; color: #ffffff; font-size: 28px; font-weight: 800; line-height: 1.1;">
                                {{ $order->full_name }}
                            </h1>
                            <p style="margin: 0 0 25px 0; color: #64748b; font-size: 16px; font-weight: 600;">
                                #{{ $order->id }}
                            </p>

                            <!-- Details Grid (Using Nested Table) -->
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td valign="top" width="50%" style="padding-bottom: 20px;">
                                        <div
                                            style="color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                                            Item</div>
                                        <div style="color: #f1f5f9; font-size: 16px; font-weight: 600;">
                                            {{ $order->hoodie->color }} / {{ $order->hoodie->size }}</div>
                                    </td>
                                    <td valign="top" width="50%" style="padding-bottom: 20px;">
                                        <div
                                            style="color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                                            Mobile</div>
                                        <div style="color: #f1f5f9; font-size: 16px; font-weight: 600;">
                                            {{ $order->mobile_number }}</div>
                                    </td>
                                </tr>
                                @if ($order->printed_name)
                                    <tr>
                                        <td colspan="2" valign="top">
                                            <div
                                                style="color: #94a3b8; font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px;">
                                                Printed Name</div>
                                            <div style="color: #38bdf8; font-size: 16px; font-weight: 600;">
                                                {{ $order->printed_name }}</div>
                                        </td>
                                    </tr>
                                @endif
                            </table>

                            <!-- Message -->
                            <div
                                style="margin-top: 25px; pt-3; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 15px;">
                                <p style="margin: 0; color: #cbd5e1; font-size: 14px; line-height: 1.5;">
                                    {{ $content }}
                                </p>
                            </div>
                        </td>

                        <!-- Right Section: QR -->
                        <td width="35%" valign="middle" align="center"
                            style="background-color: #1e293b; padding: 30px; border-left: 0;">

                            <!-- QR Frame -->
                            <div
                                style="background-color: #ffffff; padding: 10px; border-radius: 12px; display: inline-block;">
                                <img src="{{ $message->embedData($qrCode, 'qr-code.png') }}" alt="QR Code"
                                    width="140" height="140" style="display: block; border: 0;">
                            </div>

                            <!-- Scan Instruction -->
                            <div style="margin-top: 20px; text-align: center;">
                                <div style="color: #94a3b8; font-size: 12px; margin-bottom: 8px;">Scan to collect</div>
                                <div
                                    style="color: #f8fafc; font-family: monospace, Courier New, Courier; font-size: 13px; letter-spacing: 1px; opacity: 0.8;">
                                    {{ $order->mobile_number }}
                                </div>
                            </div>
                        </td>
                    </tr>
                </table>

                <!-- Footer -->
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="600"
                    style="margin-top: 20px;">
                    <tr>
                        <td align="center" style="color: #64748b; font-size: 12px;">
                            &copy; {{ date('Y') }} Fun Day. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
