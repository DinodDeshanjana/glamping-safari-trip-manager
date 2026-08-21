<?php
/**
 * Base Luxury Email Layout for Yala Green Trails
 * Variables provided:
 * - $emailTitle (string)
 * - $emailPreheader (string)
 * - $bodyContent (string - rendered HTML)
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title><?= htmlspecialchars($emailTitle ?? 'Yala Green Trails Sanctuary', ENT_QUOTES, 'UTF-8') ?></title>
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
    <style>
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
        table { border-collapse: collapse !important; }
        body { margin: 0 !important; padding: 0 !important; width: 100% !important; height: 100% !important; background-color: #F1F5F9; font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; -webkit-font-smoothing: antialiased; }
        @media screen and (max-width: 600px) {
            .email-container { width: 100% !important; max-width: 100% !important; }
            .content-padding { padding: 24px 18px !important; }
            .mobile-stack { display: block !important; width: 100% !important; }
            .mobile-center { text-align: center !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; background-color: #F1F5F9; color: #334155;">
    <!-- Preheader preview text (invisible in email body) -->
    <div style="display: none; font-size: 1px; color: #F1F5F9; line-height: 1px; max-height: 0px; max-width: 0px; opacity: 0; overflow: hidden;">
        <?= htmlspecialchars($emailPreheader ?? '', ENT_QUOTES, 'UTF-8') ?>
    </div>

    <!-- Outer Wrapper -->
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="table-layout: fixed; background-color: #F1F5F9;">
        <tr>
            <td align="center" style="padding: 30px 12px;">
                <!-- Main 600px Container -->
                <table border="0" cellpadding="0" cellspacing="0" width="600" class="email-container" style="max-width: 600px; width: 100%; background-color: #FFFFFF; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); border: 1px solid #E2E8F0;">
                    
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background: linear-gradient(135deg, #0F172A 0%, #1E293B 100%); padding: 32px 24px; text-align: center;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center">
                                        <div style="display: inline-block; padding: 6px 14px; background: rgba(246, 138, 30, 0.15); border: 1px solid rgba(246, 138, 30, 0.35); border-radius: 30px; margin-bottom: 12px;">
                                            <span style="color: #F68A1E; font-size: 11px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;">
                                                Yala National Park &bull; Sri Lanka
                                            </span>
                                        </div>
                                        <h1 style="margin: 0; color: #FFFFFF; font-size: 24px; font-weight: 800; letter-spacing: -0.5px; text-transform: none;">
                                            Yala Green Trails
                                        </h1>
                                        <p style="margin: 4px 0 0 0; color: #94A3B8; font-size: 13px; font-weight: 500; letter-spacing: 0.5px;">
                                            Luxury Glamping &amp; Wildlife Safari Sanctuary
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Email Main Body Content -->
                    <tr>
                        <td class="content-padding" style="padding: 36px 32px; background-color: #FFFFFF;">
                            <?= $bodyContent ?>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #F8FAFC; padding: 28px 32px; border-top: 1px solid #E2E8F0; text-align: center;">
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="color: #64748B; font-size: 13px; line-height: 20px;">
                                        <p style="margin: 0 0 8px 0; font-weight: 700; color: #0F172A; font-size: 14px;">
                                            Yala Green Trails Sanctuary
                                        </p>
                                        <p style="margin: 0 0 12px 0;">
                                            Palatupana Entrance Road, Yala National Park, Sri Lanka<br>
                                            Hotline: <a href="tel:+94771111111" style="color: #F68A1E; text-decoration: none; font-weight: 600;">+94 77 111 1111</a> &bull; Email: <a href="mailto:info@srilankayalasafari.lk" style="color: #F68A1E; text-decoration: none; font-weight: 600;">info@srilankayalasafari.lk</a>
                                        </p>
                                        <p style="margin: 0; font-size: 11px; color: #94A3B8;">
                                            &copy; <?= date('Y') ?> Yala Green Trails. All rights reserved. This is an automated notification regarding your trip reservation.
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>