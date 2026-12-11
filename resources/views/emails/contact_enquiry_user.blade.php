<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank you for reaching out - Al Rihan Perfumes</title>
</head>

<body
    style="margin:0;padding:0;background-color:#F5F2EC;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#222222;-webkit-font-smoothing:antialiased;">
    @php
        $fullName = trim($enquiry->full_name ?? 'Valued Customer');
        $nameParts = explode(' ', $fullName);
        $firstName = $nameParts[0] ?: $fullName;
        $submissionDate = optional($enquiry->created_at)->format('d M Y • h:i A') ?? date('d M Y • h:i A');
        $ticketId = $enquiry->id ? '#ENQ-' . $enquiry->id : '#ENQ-1';
        $messageContent = trim($enquiry->comment ?? '');
    @endphp

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
        style="background-color:#F5F2EC;padding:36px 12px;">
        <tr>
            <td align="center">
                <!-- Main Container Card -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:520px;background-color:#FFFFFF;border-radius:18px;overflow:hidden;box-shadow:0 8px 30px rgba(0,0,0,0.06);border:1px solid #EFE8DF;">

                    <!-- Top Header Bar -->
                    <tr>
                        <td style="background-color:#F6EFE6;padding:22px 28px;border-bottom:1px solid #EBE3D8;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="left" style="vertical-align:middle;">
                                        <a href="{{ url('/') }}" target="_blank"
                                            style="text-decoration:none;display:inline-block;">
                                            <img src="{{ asset('frontend/assets/images/logo.svg') }}"
                                                alt="Al Rihan Perfumes" width="80"
                                                style="max-width:80px;width:80px;height:auto;display:block;border:0;" />
                                        </a>
                                    </td>
                                    <td align="right" style="vertical-align:middle;">
                                        <span
                                            style="display:inline-block;background-color:#D4EDDA;color:#206E3B;font-size:11px;font-weight:700;letter-spacing:0.8px;padding:6px 14px;border-radius:20px;text-transform:uppercase;">
                                            ENQUIRY LOGGED
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding:28px 28px 24px;">

                            <!-- Heading & Greeting -->
                            <h1
                                style="margin:0 0 10px;font-size:22px;font-weight:800;color:#111111;line-height:1.3;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
                                Thank you for reaching out, {{ $firstName }}
                            </h1>
                            <p style="margin:0 0 22px;font-size:13.5px;color:#555555;line-height:1.6;">
                                We have received your message and assigned it to our support concierge. Our team will
                                review your request and reply via email or phone shortly.
                            </p>

                            <!-- Ticket ID & Status Dark Box -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="background-color:#231913;border-radius:12px;margin-bottom:22px;">
                                <tr>
                                    <td style="padding:18px 22px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td align="left" style="vertical-align:middle;">
                                                    <div
                                                        style="font-size:10.5px;font-weight:700;color:#A68B6E;letter-spacing:1px;text-transform:uppercase;margin-bottom:4px;">
                                                        TICKET ID
                                                    </div>
                                                    <div
                                                        style="font-size:20px;font-weight:800;color:#D4AF37;font-family:Georgia,serif,-apple-system;">
                                                        {{ $ticketId }}
                                                    </div>
                                                </td>
                                                <td align="right" style="vertical-align:middle;">
                                                    <div
                                                        style="font-size:10.5px;font-weight:700;color:#A68B6E;letter-spacing:1px;text-transform:uppercase;margin-bottom:4px;">
                                                        CURRENT STATUS
                                                    </div>
                                                    <div style="font-size:16px;font-weight:600;color:#FFFFFF;">
                                                        Under Review
                                                    </div>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Submission Summary Table -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="border:1px solid #E5DCD3;border-radius:10px;overflow:hidden;margin-bottom:20px;background-color:#FFFFFF;">
                                <tr>
                                    <td colspan="2"
                                        style="background-color:#F8F5F0;padding:10px 18px;border-bottom:1px solid #E5DCD3;font-size:11px;font-weight:800;color:#333333;letter-spacing:0.8px;text-transform:uppercase;">
                                        SUBMISSION SUMMARY
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left"
                                        style="padding:12px 18px;font-size:13px;color:#555555;font-weight:500;border-bottom:1px solid #F0EAE1;width:40%;">
                                        Full Name
                                    </td>
                                    <td align="right"
                                        style="padding:12px 18px;font-size:13px;color:#111111;font-weight:700;border-bottom:1px solid #F0EAE1;">
                                        {{ $fullName }}
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left"
                                        style="padding:12px 18px;font-size:13px;color:#555555;font-weight:500;border-bottom:1px solid #F0EAE1;">
                                        Email Address
                                    </td>
                                    <td align="right"
                                        style="padding:12px 18px;font-size:13px;color:#111111;font-weight:600;border-bottom:1px solid #F0EAE1;">
                                        {{ $enquiry->email }}
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left"
                                        style="padding:12px 18px;font-size:13px;color:#555555;font-weight:500;border-bottom:1px solid #F0EAE1;">
                                        Contact Number
                                    </td>
                                    <td align="right"
                                        style="padding:12px 18px;font-size:13px;color:#111111;font-weight:600;border-bottom:1px solid #F0EAE1;">
                                        {{ $enquiry->contact_no ?: 'N/A' }}
                                    </td>
                                </tr>
                                <tr>
                                    <td align="left"
                                        style="padding:12px 18px;font-size:13px;color:#555555;font-weight:500;">
                                        Submitted On
                                    </td>
                                    <td align="right"
                                        style="padding:12px 18px;font-size:13px;color:#111111;font-weight:600;">
                                        {{ $submissionDate }}
                                    </td>
                                </tr>
                            </table>

                            <!-- Your Message Box -->
                            <div
                                style="background-color:#FAF6EF;border:1.5px dashed #DFCDB8;border-radius:10px;padding:14px 18px;margin-bottom:26px;text-align:left;">
                                <div
                                    style="font-size:11px;font-weight:800;color:#222222;letter-spacing:0.8px;text-transform:uppercase;margin-bottom:6px;">
                                    YOUR MESSAGE
                                </div>
                                <div style="font-size:13px;color:#333333;line-height:1.55;word-break:break-word;">
                                    @if (!empty($messageContent))
                                        {!! nl2br(e($messageContent)) !!}
                                    @else
                                        <em style="color:#888888;">No additional message provided.</em>
                                    @endif
                                </div>
                            </div>

                            <!-- CTA Button -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                                style="margin-bottom:8px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ url('/') }}" target="_blank"
                                            style="display:inline-block;background:#B8860B;background:linear-gradient(135deg, #B8860B 0%, #D4AF37 50%, #A67C1E 100%);color:#FFFFFF;font-size:14px;font-weight:700;text-decoration:none;padding:13px 34px;border-radius:8px;box-shadow:0 4px 14px rgba(184,134,11,0.25);letter-spacing:0.3px;">
                                            Visit Al Rihan Store
                                        </a>
                                    </td>
                                </tr>
                            </table>

                        </td>
                    </tr>

                    <!-- Footer Bar -->
                    <tr>
                        <td
                            style="background-color:#F6EFE6;padding:18px 24px;text-align:center;border-top:1px solid #EBE3D8;">
                            <p style="margin:0;font-size:13px;line-height:1.6;color:#555555;">
                                Warm regards,<br>
                                <strong style="color:#222222;">Al Rihan Support Team</strong>
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>

</html>
