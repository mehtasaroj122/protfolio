@php
    $subject = trim((string) $contact->subject) ?: 'Portfolio inquiry';
    $submittedAt = optional($contact->created_at)->format('M d, Y · h:i A') ?: now()->format('M d, Y · h:i A');
    $initials = collect(explode(' ', trim($contact->name)))
        ->filter()
        ->take(2)
        ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Portfolio Inquiry</title>
</head>
<body style="margin:0;padding:0;background:#eef2f7;font-family:Arial,'Helvetica Neue',Helvetica,sans-serif;color:#111827;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#eef2f7;margin:0;padding:0;">
        <tr>
            <td align="center" style="padding:34px 14px;">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:640px;background:#ffffff;border-radius:18px;overflow:hidden;border:1px solid #e2e8f0;box-shadow:0 24px 70px rgba(15,23,42,0.12);">
                    <tr>
                        <td style="background:#0f172a;padding:30px 34px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td>
                                        <div style="font-size:12px;letter-spacing:0.16em;text-transform:uppercase;color:#93c5fd;font-weight:700;margin-bottom:10px;">Saroj Kumar Mehta Portfolio</div>
                                        <div style="font-size:28px;line-height:1.18;font-weight:800;color:#ffffff;margin:0;">New portfolio inquiry</div>
                                        <div style="font-size:14px;line-height:1.6;color:#cbd5e1;margin-top:10px;">A visitor submitted the contact form and is waiting for your response.</div>
                                    </td>
                                    <td width="62" align="right" valign="top">
                                        <div style="width:54px;height:54px;line-height:54px;text-align:center;border-radius:15px;background:#ffffff;color:#2563eb;font-size:18px;font-weight:800;">SK</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:30px 34px 8px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:16px;">
                                <tr>
                                    <td style="padding:22px;">
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td width="58" valign="top">
                                                    <div style="width:46px;height:46px;line-height:46px;text-align:center;border-radius:50%;background:#2563eb;color:#ffffff;font-weight:800;font-size:15px;">{{ $initials ?: 'NA' }}</div>
                                                </td>
                                                <td valign="top">
                                                    <div style="font-size:11px;letter-spacing:0.12em;text-transform:uppercase;color:#64748b;font-weight:800;margin-bottom:5px;">From</div>
                                                    <div style="font-size:18px;font-weight:800;color:#0f172a;line-height:1.35;">{{ $contact->name }}</div>
                                                    <a href="mailto:{{ $contact->email }}" style="font-size:14px;color:#2563eb;text-decoration:none;font-weight:600;">{{ $contact->email }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:18px 34px 0;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td width="50%" valign="top" style="padding:0 8px 14px 0;">
                                        <div style="border:1px solid #e5e7eb;border-radius:14px;padding:16px;background:#ffffff;">
                                            <div style="font-size:11px;letter-spacing:0.1em;text-transform:uppercase;color:#94a3b8;font-weight:800;margin-bottom:7px;">Subject</div>
                                            <div style="font-size:15px;color:#111827;font-weight:700;line-height:1.5;">{{ $subject }}</div>
                                        </div>
                                    </td>
                                    <td width="50%" valign="top" style="padding:0 0 14px 8px;">
                                        <div style="border:1px solid #e5e7eb;border-radius:14px;padding:16px;background:#ffffff;">
                                            <div style="font-size:11px;letter-spacing:0.1em;text-transform:uppercase;color:#94a3b8;font-weight:800;margin-bottom:7px;">Received</div>
                                            <div style="font-size:15px;color:#111827;font-weight:700;line-height:1.5;">{{ $submittedAt }}</div>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:4px 34px 0;">
                            <div style="font-size:11px;letter-spacing:0.12em;text-transform:uppercase;color:#64748b;font-weight:800;margin:0 0 10px;">Message</div>
                            <div style="background:#ffffff;border:1px solid #dbe3ef;border-radius:16px;padding:20px 22px;font-size:15px;line-height:1.8;color:#1f2937;white-space:pre-wrap;">{{ $contact->message }}</div>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:26px 34px 32px;">
                            <table role="presentation" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding:0 10px 10px 0;">
                                        <a href="mailto:{{ $contact->email }}?subject=Re:%20{{ rawurlencode($subject) }}" style="display:inline-block;background:#2563eb;color:#ffffff;text-decoration:none;font-size:14px;font-weight:800;padding:13px 20px;border-radius:12px;">Reply to {{ $contact->name }}</a>
                                    </td>
                                    <td style="padding:0 0 10px 0;">
                                        <a href="{{ url('/admin/messages') }}" style="display:inline-block;background:#ffffff;color:#0f172a;text-decoration:none;font-size:14px;font-weight:800;padding:12px 18px;border-radius:12px;border:1px solid #dbe3ef;">Open dashboard</a>
                                    </td>
                                </tr>
                            </table>
                            <div style="border-top:1px solid #e5e7eb;margin-top:14px;padding-top:18px;font-size:12px;line-height:1.6;color:#64748b;">
                                This message was sent from the contact form on {{ config('app.name') }}. You can reply directly to this email because the visitor's address is set as the reply-to address.
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
