<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $alertConfig['headline'] }}</title>
</head>
<body style="margin:0; padding:24px; background-color:#FAF5ED; font-family:'Helvetica Neue', Arial, sans-serif; color:#29211E;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px; margin:0 auto; background-color:#FFFFFF; border:1px solid #E6D9CC; border-radius:20px; overflow:hidden;">
        <!-- Header -->
        <tr>
            <td style="background-color:#3D261E; padding:24px 28px; border-bottom:4px solid {{ $alertConfig['accent_color'] }};">
                <span style="display:inline-block; padding:5px 11px; border-radius:999px; background-color:{{ $alertConfig['badge_bg'] }}; color:{{ $alertConfig['badge_text'] }}; font-size:10px; letter-spacing:1.4px; font-weight:700; text-transform:uppercase;">
                    {{ $alertConfig['badge'] }}
                </span>
                <h1 style="margin:12px 0 0; font-size:22px; line-height:1.3; font-weight:600; color:#FAF5ED;">
                    {{ $alertConfig['headline'] }}
                </h1>
            </td>
        </tr>

        <!-- Body -->
        <tr>
            <td style="padding:28px;">
                <p style="margin:0 0 18px; font-size:14px; line-height:1.65; color:#29211E;">
                    Hello Admin,<br><br>
                    {!! $alertConfig['message'] !!}
                </p>

                <!-- Product Summary Card -->
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#FAF3EB; border:1px solid #E6D7C5; border-radius:14px; margin-bottom:24px;">
                    <tr>
                        <td style="padding:18px 20px;">
                            <p style="margin:0 0 6px; font-size:11px; text-transform:uppercase; letter-spacing:1.2px; color:#8F5330; font-weight:700;">
                                {{ ucfirst($product->category) }}
                            </p>
                            <h2 style="margin:0 0 14px; font-size:19px; color:#3D261E;">
                                {{ $product->name }}
                            </h2>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="font-size:13px; color:#3D261E;">
                                <tr>
                                    <td style="padding:7px 0; border-top:1px solid #E6D7C5;"><strong>Remaining Stock:</strong></td>
                                    <td style="padding:7px 0; border-top:1px solid #E6D7C5; text-align:right; font-weight:700; color:{{ $alertConfig['accent_color'] }};">
                                        {{ $remainingPackets }} {{ $remainingPackets === 1 ? 'pkt' : 'pkts' }} ({{ $remainingPieces }} pcs)
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:7px 0; border-top:1px solid #E6D7C5;"><strong>Packet Price:</strong></td>
                                    <td style="padding:7px 0; border-top:1px solid #E6D7C5; text-align:right;">
                                        PKR {{ number_format($product->price, 0) }}
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:7px 0; border-top:1px solid #E6D7C5;"><strong>Alert Level:</strong></td>
                                    <td style="padding:7px 0; border-top:1px solid #E6D7C5; text-align:right; font-weight:600; color:{{ $alertConfig['badge_text'] }};">
                                        {{ $alertConfig['rule_label'] }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <a href="{{ route('admin') }}" style="display:inline-block; background-color:{{ $alertConfig['accent_color'] }}; color:#FFFFFF; text-decoration:none; font-size:13px; font-weight:700; padding:12px 22px; border-radius:999px;">
                    {{ $alertConfig['cta_text'] }}
                </a>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="padding:16px 28px; background-color:#FAF5ED; border-top:1px solid #E6D9CC; font-size:11px; color:#7A4E34;">
                Automated inventory monitor · NutriBake Admin Alerts
            </td>
        </tr>
    </table>
</body>
</html>