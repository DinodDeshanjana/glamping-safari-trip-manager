<?php
/**
 * Customer Booking Confirmed Email Template
 */
$nights = (int) (max(1, (strtotime($booking['check_out']) - strtotime($booking['check_in'])) / 86400));
?>
<div style="margin-bottom: 24px; text-align: center;">
    <div style="display: inline-block; padding: 6px 16px; background-color: #DCFCE7; color: #166534; font-weight: 800; border-radius: 30px; font-size: 13px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;">
        &check; Booking Confirmed
    </div>
    <h2 style="font-size: 22px; color: #0F172A; font-weight: 800; margin: 0 0 8px 0;">
        Your Sanctuary Experience is Confirmed!
    </h2>
    <p style="font-size: 14px; line-height: 22px; color: #475569; margin: 0;">
        Dear <strong><?= htmlspecialchars($booking['full_name'], ENT_QUOTES, 'UTF-8') ?></strong>, we are pleased to inform you that your deposit payment has been verified and your glamping reservation is officially confirmed.
    </p>
</div>

<!-- Voucher Details Box -->
<div style="background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px; margin-bottom: 24px;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td style="padding-bottom: 12px; width: 50%;">
                <span style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 2px;">Confirmation Ref</span>
                <span style="font-size: 18px; font-weight: 800; color: #0F172A; font-family: monospace;"><?= htmlspecialchars($booking['booking_reference'], ENT_QUOTES, 'UTF-8') ?></span>
            </td>
            <td style="padding-bottom: 12px; width: 50%; text-align: right;">
                <span style="font-size: 11px; font-weight: 800; color: #64748B; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 2px;">Accommodation</span>
                <span style="font-size: 14px; font-weight: 700; color: #0F172A;"><?= htmlspecialchars($booking['tent_type_name'] ?? 'Luxury Tent', ENT_QUOTES, 'UTF-8') ?><?= !empty($booking['tent_number']) ? ' (' . htmlspecialchars($booking['tent_number'], ENT_QUOTES, 'UTF-8') . ')' : '' ?></span>
            </td>
        </tr>
    </table>
</div>

<!-- Stay Dates & Schedule -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 24px; border: 1px solid #E2E8F0; border-radius: 10px; overflow: hidden;">
    <tr style="background-color: #F8FAFC;">
        <th colspan="2" style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid #E2E8F0;">
            Stay Schedule &amp; Details
        </th>
    </tr>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9; width: 40%;">Check-in Date &amp; Time</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #0F172A; font-weight: 700; border-bottom: 1px solid #F1F5F9;"><?= date('l, d F Y', strtotime($booking['check_in'])) ?><br><span style="color: #166534; font-weight: 700;">Check-in Time: 2:00 PM</span></td>
    </tr>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Check-out Date &amp; Time</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #0F172A; font-weight: 700; border-bottom: 1px solid #F1F5F9;"><?= date('l, d F Y', strtotime($booking['check_out'])) ?><br><span style="color: #64748B; font-weight: 600;">Check-out Time: 11:00 AM</span></td>
    </tr>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Duration &amp; Headcount</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;"><?= $nights ?> Night<?= $nights > 1 ? 's' : '' ?> &bull; <?= (int) $booking['number_of_guests'] ?> Guest<?= (int) $booking['number_of_guests'] > 1 ? 's' : '' ?></td>
    </tr>
    <?php if (!empty($safaris)): ?>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9; vertical-align: top;">Safari Itinerary</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;">
            <?php foreach ($safaris as $s): ?>
                <div style="margin-bottom: 4px;">&bull; <strong><?= htmlspecialchars($s['package_name'] ?? 'Safari', ENT_QUOTES, 'UTF-8') ?></strong> &ndash; <?= date('d M Y', strtotime($s['safari_date'])) ?> (<?= htmlspecialchars($s['slot_name'] ?? 'Slot', ENT_QUOTES, 'UTF-8') ?>)</div>
            <?php endforeach; ?>
        </td>
    </tr>
    <?php endif; ?>
    <?php if (!empty($meals)): ?>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9; vertical-align: top;">Dining Selections</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;">
            <?php foreach ($meals as $m): ?>
                <div>&bull; <?= htmlspecialchars($m['plan_name'] ?? 'Dining Plan', ENT_QUOTES, 'UTF-8') ?></div>
            <?php endforeach; ?>
        </td>
    </tr>
    <?php endif; ?>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #166534; font-weight: 700; background-color: #F0FDF4;">Deposit Paid (Verified)</td>
        <td style="padding: 12px 16px; font-size: 14px; color: #166534; font-weight: 800; background-color: #F0FDF4;">LKR <?= number_format((float) $booking['deposit_amount'], 2) ?></td>
    </tr>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B;">Remaining Balance Due</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #0F172A; font-weight: 700;">LKR <?= number_format((float) $booking['balance_amount'], 2) ?> (Payable at front desk upon check-in/out)</td>
    </tr>
</table>

<!-- Arrival & Important Instructions -->
<div style="background-color: #FFFBEB; border: 1px solid #FEF3C7; border-radius: 12px; padding: 20px; margin-bottom: 24px;">
    <h3 style="margin: 0 0 10px 0; font-size: 13px; font-weight: 800; color: #92400E; text-transform: uppercase; letter-spacing: 0.5px;">
        Important Arrival Guidelines
    </h3>
    <ul style="margin: 0; padding-left: 20px; font-size: 12px; color: #78350F; line-height: 20px;">
        <li>Please present a valid National Identity Card (NIC) or Passport for all staying guests during check-in.</li>
        <li>Our safari naturalist team will meet you at the camp lounge for a briefing 30 minutes before your scheduled safari session.</li>
        <li>We recommend wearing neutral, earth-toned clothing (khaki, green, beige) for safari game drives.</li>
    </ul>
</div>

<!-- Action Button -->
<div style="text-align: center; margin: 30px 0;">
    <a href="<?= $baseUrl ?>/booking/<?= (int) $booking['id'] ?>" style="display: inline-block; background-color: #F68A1E; color: #FFFFFF; font-size: 14px; font-weight: 800; text-decoration: none; padding: 14px 32px; border-radius: 50px; box-shadow: 0 4px 12px rgba(246, 138, 30, 0.3);">
        View Booking Details &amp; Voucher &rarr;
    </a>
</div>