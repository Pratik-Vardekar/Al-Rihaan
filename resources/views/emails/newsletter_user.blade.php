<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Al Rihan Perfumes Newsletter</title>
</head>

<body
    style="margin:0;padding:0;background-color:#f4f6f8;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#222;-webkit-font-smoothing:antialiased;">
    @php
        $joinedDate = optional($subscriber->created_at)->format('d M Y • h:i A') ?? date('d M Y • h:i A');
    @endphp
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color:#f4f6f8;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:620px;background-color:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.06);border:1px solid #e5e7eb;">

                    <!-- Status Banner -->
                    <tr>
                        <td style="background-color:#1E1714;padding:26px 28px;text-align:left;color:#ffffff;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <td width="80" align="left" valign="middle" style="padding-right:20px;">
                                        <a href="{{ url('/') }}" target="_blank"
                                            style="text-decoration:none;display:block;">
                                            <img src="{{ asset('frontend/assets/images/logo.svg') }}"
                                                alt="Al Rihan Perfumes" width="80"
                                                style="max-width:80px;width:80px;height:auto;display:block;border:0;" />
                                        </a>
                                    </td>
                                    <td align="left" valign="middle">
                                        <span
                                            style="display:inline-block;background-color:rgba(213,173,99,0.2);color:#D5AD63;border:1px solid rgba(213,173,99,0.4);font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;padding:4px 14px;border-radius:20px;margin-bottom:10px;">
                                            ✨ VIP Privilege
                                        </span>
                                        <h1
                                            style="margin:0 0 6px;font-size:22px;font-weight:700;color:#ffffff;line-height:1.3;">
                                            Welcome to Al Rihan!
                                        </h1>
                                        <p style="margin:0;font-size:13px;color:#d1d5db;">
                                            📅 Joined: <strong style="color:#ffffff;">{{ $joinedDate }}</strong>
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding:28px 28px 20px;">
                            <p style="margin:0 0 14px;font-size:16px;color:#111827;line-height:1.5;">
                                Hello Fragrance Lover,
                            </p>
                            <p style="margin:0 0 20px;font-size:14px;line-height:1.6;color:#4b5563;">
                                Thank you for subscribing to <strong>Al Rihan Perfumes</strong>! You are now part of our
                                exclusive inner circle and will receive priority access to:
                            </p>

                            <!-- Perks Grid -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background-color:#fbf9f6;border:1px solid #eee6dc;border-radius:10px;margin-bottom:24px;font-size:13px;">
                                <tr>
                                    <td style="padding:16px 20px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding:6px 0;color:#1e293b;">
                                                    🌟 <strong>New Fragrance Launches:</strong> First look at artisanal
                                                    scents and luxury collections
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;color:#1e293b;">
                                                    🏷️ <strong>Exclusive Member Perks:</strong> Private seasonal
                                                    promotions and member discounts
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding:6px 0;color:#1e293b;">
                                                    🌿 <strong>Olfactory Notes &amp; Guides:</strong> Scent curation,
                                                    longevity tips, and fragrance layering guides
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Subscribed Email Card -->
                            <p style="margin:0 0 22px;font-size:13px;color:#64748b;text-align:center;">
                                Subscribed Email: <strong style="color:#111827;">{{ $subscriber->email }}</strong>
                            </p>

                            <!-- CTA -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin:20px 0;text-align:center;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/') }}"
                                            style="display:inline-block;background:linear-gradient(135deg,#B8860B 0%,#D4AF37 50%,#AA771C 100%);color:#FFFFFF;padding:12px 32px;font-size:14px;font-weight:700;text-decoration:none;border-radius:8px;box-shadow:0 4px 14px rgba(184,134,11,0.3);">
                                            Explore Fragrance Collections
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:20px 0 0;font-size:13px;line-height:1.6;color:#6b7280;text-align:center;">
                                Warm regards,<br>
                                <strong style="color:#111827;">Team Al Rihan Perfumes</strong>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td
                            style="background-color:#f8fafc;padding:20px 28px;text-align:center;font-size:12px;color:#94a3b8;border-top:1px solid #e5e7eb;">
                            <p style="margin:0 0 4px;color:#64748b;font-weight:600;">Al Rihan Perfumes</p>
                            <p style="margin:0;">&copy; {{ date('Y') }} Al Rihan Perfumes. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
