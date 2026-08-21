<?php
/**
 * Admin Notification for New Booking Request
 */
$nights = (int) (max(1, (strtotime($booking['check_out']) - strtotime($booking['check_in'])) / 86400));
?>
<div style="margin-bottom: 24px;">
    <div style="display: inline-block; padding: 4px 10px; background-color: #E0F2FE; color: #0369A1; font-weight: 800; border-radius: 6px; font-size: 11px; text-transform: uppercase; margin-bottom: 10px;">
        New Reservation Alert
    </div>
    <h2 style="font-size: 18px; color: #0F172A; font-weight: 800; margin: 0 0 8px 0;">
        New Booking Request Received
    </h2>
    <p style="font-size: 14px; line-height: 22px; color: #475569; margin: 0;">
        A new booking has been submitted by <strong><?= htmlspecialchars($booking['full_name'], ENT_QUOTES, 'UTF-8') ?></strong> and is currently awaiting deposit payment.
    </p>
</div>

<!-- Customer & Booking Details Table -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 24px; border: 1px solid #E2E8F0; border-radius: 10px; overflow: hidden;">
    <tr style="background-color: #F8FAFC;">
        <th colspan="2" style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 800; color: #0F172A; text-transform: uppercase; border-bottom: 1px solid #E2E8F0;">
            Customer &amp; Trip Details
        </th>
    </tr>
    <tr>
        <td style="padding: 10px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9; width: 38%;">Reference</td>
        <td style="padding: 10px 16px; font-size: 14px; color: #0F172A; font-weight: 800; font-family: monospace; border-bottom: 1px solid #F1F5F9;"><?= htmlspecialchars($booking['booking_reference'], ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <tr>
        <td style="padding: 10px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Customer Name</td>
        <td style="padding: 10px 16px; font-size: 13px; color: #0F172A; font-weight: 700; border-bottom: 1px solid #F1F5F9;"><?= htmlspecialchars($booking['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <tr>
        <td style="padding: 10px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Email Address</td>
        <td style="padding: 10px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;"><a href="mailto:<?= htmlspecialchars($booking['email'], ENT_QUOTES, 'UTF-8') ?>" style="color: #F68A1E; text-decoration: none;"><?= htmlspecialchars($booking['email'], ENT_QUOTES, 'UTF-8') ?></a></td>
    </tr>
    <tr>
        <td style="padding: 10px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Phone Number</td>
        <td style="padding: 10px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;"><?= htmlspecialchars($booking['phone'] ?? 'N/A', ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <tr>
        <td style="padding: 10px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Accommodation</td>
        <td style="padding: 10px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;"><?= htmlspecialchars($booking['tent_type_name'] ?? 'Tent', ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <tr>
        <td style="padding: 10px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Stay Dates</td>
        <td style="padding: 10px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;"><?= date('d M Y', strtotime($booking['check_in'])) ?> &ndash; <?= date('d M Y', strtotime($booking['check_out'])) ?> (<?= $nights ?> Nights, <?= (int) $booking['number_of_guests'] ?> Guests)</td>
    </tr>
    <tr>
        <td style="padding: 10px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Total Value</td>
        <td style="padding: 10px 16px; font-size: 14px; color: #0F172A; font-weight: 800; border-bottom: 1px solid #F1F5F9;">LKR <?= number_format((float) $booking['total_amount'], 2) ?></td>
    </tr>
    <tr>
        <td style="padding: 10px 16px; font-size: 13px; color: #C2410C; font-weight: 700; background-color: #FFF7ED;">Deposit Expected</td>
        <td style="padding: 10px 16px; font-size: 14px; color: #C2410C; font-weight: 800; background-color: #FFF7ED;">LKR <?= number_format((float) $booking['deposit_amount'], 2) ?></td>
    </tr>
</table>

<!-- Action Link -->
<div style="text-align: center; margin: 28px 0;">
    <a href="<?= $baseUrl ?>/admin/bookings" style="display: inline-block; background-color: #0F172A; color: #FFFFFF; font-size: 13px; font-weight: 800; text-decoration: none; padding: 12px 28px; border-radius: 8px;">
        Open Admin Bookings Dashboard &rarr;
    </a>
</div>