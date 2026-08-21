<?php
/**
 * 24h Pre-Arrival Check-in Reminder Email Template
 */
?>
<div style="margin-bottom: 24px; text-align: center;">
    <div style="display: inline-block; padding: 6px 16px; background-color: #FEF3C7; color: #92400E; font-weight: 800; border-radius: 30px; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;">
        &bull; 24 Hours to Arrival
    </div>
    <h2 style="font-size: 22px; color: #0F172A; font-weight: 800; margin: 0 0 8px 0;">
        Your Yala Safari Adventure Begins Tomorrow!
    </h2>
    <p style="font-size: 14px; line-height: 22px; color: #475569; margin: 0;">
        Dear <strong><?= htmlspecialchars($booking['full_name'], ENT_QUOTES, 'UTF-8') ?></strong>, we are preparing your luxury glamping tent and look forward to welcoming you tomorrow!
    </p>
</div>

<!-- Arrival Schedule Box -->
<div style="background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px; margin-bottom: 24px;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 13px; color: #334155;">
        <tr>
            <td style="padding-bottom: 8px; color: #64748B; width: 40%;">Check-in Time:</td>
            <td style="padding-bottom: 8px; font-weight: 700; color: #166534;">Tomorrow from 2:00 PM</td>
        </tr>
        <tr>
            <td style="padding-bottom: 8px; color: #64748B;">Accommodation:</td>
            <td style="padding-bottom: 8px; font-weight: 700;"><?= htmlspecialchars($booking['tent_type_name'] ?? 'Luxury Tent', ENT_QUOTES, 'UTF-8') ?><?= !empty($booking['tent_number']) ? ' (' . htmlspecialchars($booking['tent_number'], ENT_QUOTES, 'UTF-8') . ')' : '' ?></td>
        </tr>
        <tr>
            <td style="padding-bottom: 8px; color: #64748B;">Sanctuary Location:</td>
            <td style="padding-bottom: 8px; font-weight: 600;">Palatupana Road, Yala National Park Entrance</td>
        </tr>
        <tr>
            <td style="color: #64748B;">Front Desk Hotline:</td>
            <td style="font-weight: 700; color: #F68A1E;">+94 77 111 1111</td>
        </tr>
    </table>
</div>

<!-- Tips for Game Drives -->
<div style="background-color: #FFF7ED; border: 1px solid #FED7AA; border-radius: 12px; padding: 18px 20px; margin-bottom: 24px;">
    <h3 style="margin: 0 0 8px 0; font-size: 13px; font-weight: 800; color: #C2410C; text-transform: uppercase;">
        Safari Packing Tips
    </h3>
    <ul style="margin: 0; padding-left: 20px; font-size: 12px; color: #9A3412; line-height: 20px;">
        <li>Binoculars and camera with telephoto zoom lens.</li>
        <li>Comfortable neutral-colored clothing, hat, and sunscreen.</li>
        <li>Passports or NICs for all guests (required for park entry permits).</li>
    </ul>
</div>

<div style="text-align: center; margin: 28px 0;">
    <a href="<?= $baseUrl ?>/booking/<?= (int) $booking['id'] ?>" style="display: inline-block; background-color: #F68A1E; color: #FFFFFF; font-size: 14px; font-weight: 800; text-decoration: none; padding: 14px 32px; border-radius: 50px; box-shadow: 0 4px 12px rgba(246, 138, 30, 0.3);">
        View Booking Voucher &rarr;
    </a>
</div>