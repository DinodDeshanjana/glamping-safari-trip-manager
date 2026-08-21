<?php
/**
 * Customer Booking Cancelled Email Template
 */
?>
<div style="margin-bottom: 24px;">
    <div style="display: inline-block; padding: 4px 12px; background-color: #F1F5F9; color: #475569; font-weight: 800; border-radius: 6px; font-size: 12px; text-transform: uppercase; margin-bottom: 12px;">
        Reservation Cancelled
    </div>
    <h2 style="font-size: 20px; color: #0F172A; font-weight: 800; margin: 0 0 8px 0;">
        Booking Cancellation Notice
    </h2>
    <p style="font-size: 14px; line-height: 22px; color: #475569; margin: 0 0 16px 0;">
        Dear <?= htmlspecialchars($booking['full_name'], ENT_QUOTES, 'UTF-8') ?>, this is to confirm that your booking <strong><?= htmlspecialchars($booking['booking_reference'], ENT_QUOTES, 'UTF-8') ?></strong> has been cancelled.
    </p>
</div>

<!-- Summary & Reason -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="margin-bottom: 24px; border: 1px solid #E2E8F0; border-radius: 10px; overflow: hidden;">
    <tr style="background-color: #F8FAFC;">
        <th colspan="2" style="padding: 12px 16px; text-align: left; font-size: 13px; font-weight: 800; color: #0F172A; text-transform: uppercase; border-bottom: 1px solid #E2E8F0;">
            Cancelled Reservation Details
        </th>
    </tr>
    <tr>
        <td style="padding: 10px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9; width: 38%;">Reference</td>
        <td style="padding: 10px 16px; font-size: 14px; color: #0F172A; font-weight: 800; font-family: monospace; border-bottom: 1px solid #F1F5F9;"><?= htmlspecialchars($booking['booking_reference'], ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <tr>
        <td style="padding: 10px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Accommodation</td>
        <td style="padding: 10px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;"><?= htmlspecialchars($booking['tent_type_name'] ?? 'Luxury Tent', ENT_QUOTES, 'UTF-8') ?></td>
    </tr>
    <tr>
        <td style="padding: 10px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Stay Dates</td>
        <td style="padding: 10px 16px; font-size: 13px; color: #0F172A; font-weight: 600; border-bottom: 1px solid #F1F5F9;"><?= date('d M Y', strtotime($booking['check_in'])) ?> &ndash; <?= date('d M Y', strtotime($booking['check_out'])) ?></td>
    </tr>
    <?php if (!empty($reason)): ?>
    <tr>
        <td style="padding: 10px 16px; font-size: 13px; color: #64748B; border-bottom: 1px solid #F1F5F9;">Cancellation Reason</td>
        <td style="padding: 10px 16px; font-size: 13px; color: #DC2626; font-weight: 600; border-bottom: 1px solid #F1F5F9;"><?= nl2br(htmlspecialchars($reason, ENT_QUOTES, 'UTF-8')) ?></td>
    </tr>
    <?php endif; ?>
</table>

<p style="font-size: 13px; line-height: 20px; color: #64748B; margin: 0 0 20px 0;">
    If this cancellation was in error or you would like to make an inquiry regarding refunds, please feel free to reach out to our guest support team at <a href="mailto:info@srilankayalasafari.lk" style="color: #F68A1E; text-decoration: none; font-weight: 600;">info@srilankayalasafari.lk</a> or call us directly at <strong>+94 77 111 1111</strong>.
</p>