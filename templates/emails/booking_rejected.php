<?php
/**
 * Customer Payment Slip Rejected Email Template
 */
?>
<div style="margin-bottom: 24px;">
    <div style="display: inline-block; padding: 4px 12px; background-color: #FEE2E2; color: #991B1B; font-weight: 800; border-radius: 6px; font-size: 12px; text-transform: uppercase; margin-bottom: 12px;">
        Payment Verification Update
    </div>
    <h2 style="font-size: 20px; color: #0F172A; font-weight: 800; margin: 0 0 8px 0;">
        Action Required: Payment Slip Not Verified
    </h2>
    <p style="font-size: 14px; line-height: 22px; color: #475569; margin: 0 0 16px 0;">
        Dear <?= htmlspecialchars($booking['full_name'], ENT_QUOTES, 'UTF-8') ?>, our finance verification team has reviewed your uploaded deposit slip for booking <strong><?= htmlspecialchars($booking['booking_reference'], ENT_QUOTES, 'UTF-8') ?></strong>, but was unable to verify the transaction.
    </p>
</div>

<!-- Reason Box -->
<div style="background-color: #FEF2F2; border-left: 4px solid #EF4444; padding: 16px 20px; border-radius: 4px 10px 10px 4px; margin-bottom: 24px;">
    <div style="font-size: 12px; font-weight: 800; color: #991B1B; text-transform: uppercase; margin-bottom: 4px;">
        Reason for Rejection
    </div>
    <div style="font-size: 14px; color: #7F1D1D; line-height: 20px; font-weight: 600;">
        <?= nl2br(htmlspecialchars($reason ?? 'The submitted payment slip was unclear or did not match the bank transaction.', ENT_QUOTES, 'UTF-8')) ?>
    </div>
</div>

<!-- Next Steps -->
<div style="background-color: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px; margin-bottom: 24px;">
    <h3 style="margin: 0 0 10px 0; font-size: 13px; font-weight: 800; color: #0F172A; text-transform: uppercase;">
        How to re-upload your deposit slip:
    </h3>
    <ol style="margin: 0; padding-left: 20px; font-size: 13px; color: #475569; line-height: 22px;">
        <li>Ensure the deposit amount of <strong>LKR <?= number_format((float) $booking['deposit_amount'], 2) ?></strong> is clearly visible.</li>
        <li>Ensure the bank transaction reference, date, and account details are legible.</li>
        <li>Click the button below to upload a high-resolution screenshot or PDF receipt.</li>
    </ol>
</div>

<!-- Action Button -->
<div style="text-align: center; margin: 30px 0;">
    <a href="<?= $baseUrl ?>/booking/<?= (int) $booking['id'] ?>" style="display: inline-block; background-color: #EF4444; color: #FFFFFF; font-size: 14px; font-weight: 800; text-decoration: none; padding: 14px 32px; border-radius: 50px; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);">
        Upload New Payment Slip &rarr;
    </a>
</div>