<?php
/**
 * Customer Booking Submitted (Payment Pending) Email Template
 * Variables:
 * - $booking (array with user, tent, safaris, meals details)
 * - $safaris (array)
 * - $meals (array)
 * - $baseUrl (string)
 * - $paymentSlipWindowMinutes (int)
 */
$nights = (int) (max(1, (strtotime($booking['check_out']) - strtotime($booking['check_in'])) / 86400));
?>
<div style="margin-bottom: 24px;">
    <p style="font-size: 16px; color: #0F172A; font-weight: 700; margin: 0 0 8px 0;">
        Dear <?= htmlspecialchars($booking['full_name'], ENT_QUOTES, 'UTF-8') ?>,
    </p>
    <p style="font-size: 14px; line-height: 22px; color: #475569; margin: 0 0 16px 0;">
        Thank you for reserving your luxury glamping stay with <strong>Yala Green Trails Sanctuary</strong>. Your booking request has been received and is currently <span style="display: inline-block; padding: 2px 8px; background-color: #FEF3C7; color: #92400E; font-weight: 700; border-radius: 6px; font-size: 12px;">Awaiting Deposit Payment</span>.
    </p>
    <p style="font-size: 13px; line-height: 20px; color: #64748B; margin: 0;">
        Please note that your tent reservation is tentatively held. Your booking will be <strong>fully confirmed</strong> once your deposit payment slip is uploaded and verified by our finance team.
    </p>
    <p style="font-size: 13px; line-height: 20px; color: #9A3412; background-color: #FFF7ED; border: 1px solid #FED7AA; border-radius: 8px; padding: 12px 14px; margin: 14px 0 0;">
        <strong>Time-sensitive:</strong> Please upload your deposit payment slip within <?= (int) $paymentSlipWindowMinutes ?> minutes to keep your reservation. The reservation hold will be released if the deadline passes.
    </p>
</div>

<!-- Booking Reference Box -->
<div style="background-color: #FFF7ED; border: 1px solid #FFEDD5; border-radius: 12px; padding: 18px 20px; margin-bottom: 24px; text-align: center;">
    <div style="font-size: 12px; color: #C2410C; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 4px;">
        Booking Reference Number
    </div>
    <div style="font-size: 22px; font-weight: 800; color: #0F172A; letter-spacing: 1px; font-family: monospace;">
        <?= htmlspecialchars($booking['booking_reference'], ENT_QUOTES, 'UTF-8') ?>
    </div>
</div>

<!-- Reservation Summary Table -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 24px; border: 1px solid #E2E8F0; border-radius: 10px; overflow: hidden;">
    <tr style="background-color: #F8FAFC;">
        <th colspan="2" style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid #E2E8F0;">
            Reservation Summary
        </th>
    </tr>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9; width: 40%;">Accommodation</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #0F172A; font-weight: 700; border-bottom: 1px solid #F1F5F9;"><?= htmlspecialchars($booking['tent_type_name'] ?? 'Luxury Tent', ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Check-in Date</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;"><?= date('D, d M Y', strtotime($booking['check_in'])) ?> (From 2:00 PM)</td>
    </tr>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Check-out Date</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;"><?= date('D, d M Y', strtotime($booking['check_out'])) ?> (Until 11:00 AM)</td>
    </tr>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Duration &amp; Guests</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;"><?= $nights ?> Night<?= $nights > 1 ? 's' : '' ?> &bull; <?= (int) $booking['number_of_guests'] ?> Guest<?= (int) $booking['number_of_guests'] > 1 ? 's' : '' ?></td>
    </tr>
    <?php if (!empty($safaris)): ?>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9; vertical-align: top;">Safari Tours</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;">
            <?php foreach ($safaris as $s): ?>
                <div>&bull; <?= htmlspecialchars($s['package_name'] ?? 'Safari', ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($s['slot_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>) &ndash; <?= date('d M', strtotime($s['safari_date'])) ?> (<?= (int)$s['guest_count'] ?> guests)</div>
            <?php endforeach; ?>
        </td>
    </tr>
    <?php endif; ?>
    <?php if (!empty($meals)): ?>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9; vertical-align: top;">Meal Plans</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;">
            <?php foreach ($meals as $m): ?>
                <div>&bull; <?= htmlspecialchars($m['plan_name'] ?? 'Meal Plan', ENT_QUOTES, 'UTF-8') ?> (<?= (int)$m['guest_count'] ?> guests)</div>
            <?php endforeach; ?>
        </td>
    </tr>
    <?php endif; ?>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B;">Total Amount</td>
        <td style="padding: 12px 16px; font-size: 14px; color: #0F172A; font-weight: 700;">LKR <?= number_format((float) $booking['total_amount'], 2) ?></td>
    </tr>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #C2410C; font-weight: 700; background-color: #FFF7ED;">Deposit Required (30%)</td>
        <td style="padding: 12px 16px; font-size: 15px; color: #C2410C; font-weight: 800; background-color: #FFF7ED;">LKR <?= number_format((float) $booking['deposit_amount'], 2) ?></td>
    </tr>
    <tr>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B;">Balance Due at Check-in</td>
        <td style="padding: 12px 16px; font-size: 13px; color: #64748B; font-weight: 600;">LKR <?= number_format((float) $booking['balance_amount'], 2) ?></td>
    </tr>
</table>

<!-- Bank Transfer Details Box -->
<div style="background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px; margin-bottom: 24px;">
    <h3 style="margin: 0 0 12px 0; font-size: 14px; font-weight: 800; color: #0F172A; text-transform: uppercase; letter-spacing: 0.5px;">
        Bank Transfer Instructions
    </h3>
    <table border="0" cellpadding="0" cellspacing="0" width="100%" style="font-size: 13px; color: #334155; line-height: 20px;">
        <tr><td style="padding: 3px 0; color: #64748B; width: 35%;">Bank:</td><td style="font-weight: 700;">Bank of Ceylon (BOC)</td></tr>
        <tr><td style="padding: 3px 0; color: #64748B;">Account Name:</td><td style="font-weight: 700;">Sri Lanka Yala Safari (Pvt) Ltd</td></tr>
        <tr><td style="padding: 3px 0; color: #64748B;">Account Number:</td><td style="font-weight: 800; font-family: monospace; font-size: 14px; color: #0F172A;">8001234567</td></tr>
        <tr><td style="padding: 3px 0; color: #64748B;">Branch:</td><td style="font-weight: 700;">Tissamaharama Branch (084)</td></tr>
        <tr><td style="padding: 3px 0; color: #64748B;">Reference:</td><td style="font-weight: 800; color: #C2410C; font-family: monospace;"><?= htmlspecialchars($booking['booking_reference'], ENT_QUOTES, 'UTF-8') ?></td></tr>
    </table>
    <p style="margin: 12px 0 0 0; font-size: 12px; color: #64748B; line-height: 18px;">
        * Please include your booking reference (<strong><?= htmlspecialchars($booking['booking_reference'], ENT_QUOTES, 'UTF-8') ?></strong>) as the transaction description/remark.
    </p>
</div>

<!-- Action Button -->
<div style="text-align: center; margin: 30px 0;">
    <a href="<?= $baseUrl ?>/booking/<?= (int) $booking['id'] ?>" style="display: inline-block; background-color: #F68A1E; color: #FFFFFF; font-size: 14px; font-weight: 800; text-decoration: none; padding: 14px 32px; border-radius: 50px; box-shadow: 0 4px 12px rgba(246, 138, 30, 0.3);">
        Upload Payment Slip &rarr;
    </a>
</div>