<?php

declare(strict_types=1);

namespace App\Services;

use App\Config\Config;
use App\Models\Booking;
use App\Models\BookingMeal;
use App\Models\EmailLog;
use App\Models\Safari;
use App\Models\User;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use PHPMailer\PHPMailer\PHPMailer;

/**
 * Enterprise Email Notification Service powered by PHPMailer + Gmail SMTP.
 * Supports HTML email templates, email logging, and duplicate prevention.
 */
class EmailService
{
    /**
     * Sends the "Booking Request Received" (Payment Pending) email to the customer.
     */
    public static function sendBookingSubmitted(int $bookingId): bool
    {
        $booking = Booking::withDetails($bookingId);
        if (!$booking || empty($booking['email'])) {
            return false;
        }

        $safaris = Safari::allForBooking($bookingId);
        $meals = BookingMeal::allForBooking($bookingId);
        $baseUrl = self::baseUrl();

        $subject = 'Booking Request Received - ' . $booking['booking_reference'];
        $html = self::render('booking_submitted', [
            'emailTitle' => $subject,
            'emailPreheader' => 'Your booking request ' . $booking['booking_reference'] . ' has been received. Please review your deposit payment details.',
            'booking' => $booking,
            'safaris' => $safaris,
            'meals' => $meals,
            'baseUrl' => $baseUrl,
            'paymentSlipWindowMinutes' => BookingService::PAYMENT_SLIP_WINDOW_MINUTES,
        ]);

        return self::dispatch(
            (string) $booking['email'],
            (string) $booking['full_name'],
            $subject,
            $html,
            'booking_submitted',
            $bookingId
        );
    }

    /**
     * Sends the "New Booking Notification" alert to the Administrator(s).
     */
    public static function sendAdminNewBooking(int $bookingId): bool
    {
        $booking = Booking::withDetails($bookingId);
        if (!$booking) {
            return false;
        }

        $adminEmail = (string) Config::get('ADMIN_EMAIL', 'admin@srilankayalasafari.lk');
        if (!filter_var($adminEmail, FILTER_VALIDATE_EMAIL)) {
            // Fallback to first admin user in database
            $adminUser = User::db()->fetch(
                'SELECT u.email FROM users u JOIN roles r ON r.id = u.role_id WHERE r.role_name = "System Administrator" LIMIT 1'
            );
            $adminEmail = $adminUser['email'] ?? 'admin@srilankayalasafari.lk';
        }

        $baseUrl = self::baseUrl();
        $subject = '[Admin Alert] New Booking - ' . $booking['booking_reference'] . ' (' . $booking['full_name'] . ')';
        $html = self::render('admin_new_booking', [
            'emailTitle' => $subject,
            'emailPreheader' => 'New reservation request ' . $booking['booking_reference'] . ' from ' . $booking['full_name'] . ' awaiting deposit verification.',
            'booking' => $booking,
            'baseUrl' => $baseUrl,
        ]);

        return self::dispatch(
            $adminEmail,
            'System Administrator',
            $subject,
            $html,
            'admin_new_booking',
            $bookingId
        );
    }

    /**
     * Sends the official "Booking Confirmed" voucher email to the customer.
     */
    public static function sendBookingConfirmed(int $bookingId, bool $force = false): bool
    {
        $booking = Booking::withDetails($bookingId);
        if (!$booking || empty($booking['email'])) {
            return false;
        }

        $safaris = Safari::allForBooking($bookingId);
        $meals = BookingMeal::allForBooking($bookingId);
        $baseUrl = self::baseUrl();

        $subject = 'Booking Confirmed - ' . $booking['booking_reference'];
        $html = self::render('booking_confirmed', [
            'emailTitle' => $subject,
            'emailPreheader' => 'Great news! Your booking ' . $booking['booking_reference'] . ' has been verified and confirmed. Check-in is at 2:00 PM on ' . date('d M Y', strtotime($booking['check_in'])) . '.',
            'booking' => $booking,
            'safaris' => $safaris,
            'meals' => $meals,
            'baseUrl' => $baseUrl,
        ]);

        return self::dispatch(
            (string) $booking['email'],
            (string) $booking['full_name'],
            $subject,
            $html,
            'booking_confirmed',
            $bookingId,
            $force
        );
    }

    /**
     * Sends the "Payment Verification Update" (Rejected Slip) notice to the customer.
     */
    public static function sendPaymentRejected(int $bookingId, string $reason): bool
    {
        $booking = Booking::withDetails($bookingId);
        if (!$booking || empty($booking['email'])) {
            return false;
        }

        $baseUrl = self::baseUrl();
        $subject = 'Payment Verification Update - ' . $booking['booking_reference'];
        $html = self::render('booking_rejected', [
            'emailTitle' => $subject,
            'emailPreheader' => 'Action required on your booking ' . $booking['booking_reference'] . '. Please re-upload your payment slip.',
            'booking' => $booking,
            'reason' => $reason,
            'baseUrl' => $baseUrl,
        ]);

        return self::dispatch(
            (string) $booking['email'],
            (string) $booking['full_name'],
            $subject,
            $html,
            'booking_rejected',
            $bookingId,
            true // Allow re-sending if rejected multiple times
        );
    }

    /**
     * Sends the "Booking Cancelled" email to the customer.
     */
    public static function sendBookingCancelled(int $bookingId, string $reason = ''): bool
    {
        $booking = Booking::withDetails($bookingId);
        if (!$booking || empty($booking['email'])) {
            return false;
        }

        $baseUrl = self::baseUrl();
        $subject = 'Booking Cancelled - ' . $booking['booking_reference'];
        $html = self::render('booking_cancelled', [
            'emailTitle' => $subject,
            'emailPreheader' => 'Your booking ' . $booking['booking_reference'] . ' has been cancelled.',
            'booking' => $booking,
            'reason' => $reason,
            'baseUrl' => $baseUrl,
        ]);

        return self::dispatch(
            (string) $booking['email'],
            (string) $booking['full_name'],
            $subject,
            $html,
            'booking_cancelled',
            $bookingId,
            true
        );
    }

    /**
     * Sends the "24h Check-in Reminder" email to the customer.
     */
    public static function sendCheckinReminder(int $bookingId, bool $force = false): bool
    {
        $booking = Booking::withDetails($bookingId);
        if (!$booking || empty($booking['email'])) {
            return false;
        }

        $baseUrl = self::baseUrl();
        $subject = 'Check-in Reminder: Your Yala Safari Adventure Begins Tomorrow! - ' . $booking['booking_reference'];
        $html = self::render('checkin_reminder', [
            'emailTitle' => $subject,
            'emailPreheader' => 'Your glamping stay starts tomorrow at 2:00 PM. Here is your pre-arrival guide and directions.',
            'booking' => $booking,
            'baseUrl' => $baseUrl,
        ]);

        return self::dispatch(
            (string) $booking['email'],
            (string) $booking['full_name'],
            $subject,
            $html,
            'checkin_reminder',
            $bookingId,
            $force
        );
    }

    /**
     * Low-level dispatcher: builds PHPMailer instance, applies duplicate prevention,
     * catches exceptions, and logs delivery status to database and log file.
     */
    private static function dispatch(
        string $toEmail,
        string $toName,
        string $subject,
        string $htmlBody,
        string $emailType,
        ?int $bookingId = null,
        bool $force = false
    ): bool {
        // 1. Email format validation
        $toEmail = trim($toEmail);
        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            self::logError($bookingId, $toEmail, $emailType, 'Invalid recipient email address format: ' . $toEmail);
            EmailLog::record($bookingId, $toEmail, $emailType, $subject, 'failed', 'Invalid recipient email address');
            return false;
        }

        // 2. Duplicate prevention (unless forced)
        if (!$force && $bookingId !== null && EmailLog::hasSent($bookingId, $emailType)) {
            return true;
        }

        // 3. SMTP configuration inspection
        $mailHost = (string) Config::get('MAIL_HOST', 'smtp.gmail.com');
        $mailPort = (int) Config::get('MAIL_PORT', 587);
        $mailUsername = (string) Config::get('MAIL_USERNAME', '');
        $mailPassword = (string) Config::get('MAIL_PASSWORD', '');
        $mailEncryption = strtolower((string) Config::get('MAIL_ENCRYPTION', 'tls'));
        $fromAddress = (string) Config::get('MAIL_FROM_ADDRESS', $mailUsername);
        $fromName = (string) Config::get('MAIL_FROM_NAME', 'Yala Green Trails Sanctuary');

        if ($fromAddress === '' || !filter_var($fromAddress, FILTER_VALIDATE_EMAIL)) {
            $fromAddress = $mailUsername !== '' ? $mailUsername : 'no-reply@srilankayalasafari.lk';
        }

        if (empty($mailUsername) || empty($mailPassword)) {
            $msg = 'SMTP configuration is incomplete: MAIL_USERNAME or MAIL_PASSWORD missing in .env';
            self::logError($bookingId, $toEmail, $emailType, $msg);
            EmailLog::record($bookingId, $toEmail, $emailType, $subject, 'failed', $msg);
            return false;
        }

        try {
            $mail = new PHPMailer(true);

            // Server settings
            $mail->isSMTP();
            $mail->Host = $mailHost;
            $mail->SMTPAuth = true;
            $mail->Username = $mailUsername;
            $mail->Password = $mailPassword;

            if ($mailEncryption === 'ssl' || $mailPort === 465) {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            } else {
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            }

            $mail->Port = $mailPort;
            $mail->CharSet = 'UTF-8';
            $mail->Timeout = 10;

            // Sender & Recipient
            $mail->setFrom($fromAddress, $fromName);
            $mail->addAddress($toEmail, $toName);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $htmlBody;
            $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />', '</p>', '</div>', '</tr>'], "\n", $htmlBody));

            $mail->send();

            // Record successful delivery
            EmailLog::record($bookingId, $toEmail, $emailType, $subject, 'sent', null);
            return true;
        } catch (PHPMailerException $e) {
            $errorMsg = 'PHPMailer error: ' . $e->getMessage();
            self::logError($bookingId, $toEmail, $emailType, $errorMsg);
            EmailLog::record($bookingId, $toEmail, $emailType, $subject, 'failed', $errorMsg);
            return false;
        } catch (\Throwable $e) {
            $errorMsg = 'General Mailer exception: ' . $e->getMessage();
            self::logError($bookingId, $toEmail, $emailType, $errorMsg);
            EmailLog::record($bookingId, $toEmail, $emailType, $subject, 'failed', $errorMsg);
            return false;
        }
    }

    /**
     * Renders an email template inside the base email layout.
     */
    private static function render(string $templateName, array $data): string
    {
        $templatePath = dirname(__DIR__, 2) . '/templates/emails/' . $templateName . '.php';
        $layoutPath = dirname(__DIR__, 2) . '/templates/emails/layouts/email_layout.php';

        if (!is_file($templatePath)) {
            return '<h1>' . htmlspecialchars($data['emailTitle'] ?? 'Notification', ENT_QUOTES, 'UTF-8') . '</h1>';
        }

        // 1. Render child template
        extract($data, EXTR_SKIP);
        ob_start();
        require $templatePath;
        $bodyContent = ob_get_clean();

        // 2. Render inside master email layout
        if (is_file($layoutPath)) {
            ob_start();
            require $layoutPath;
            return (string) ob_get_clean();
        }

        return (string) $bodyContent;
    }

    /**
     * Resolves the application base URL for inclusion in email links.
     */
    private static function baseUrl(): string
    {
        $configured = (string) Config::get('APP_URL', '');
        if ($configured !== '') {
            return rtrim($configured, '/');
        }

        if (function_exists('url')) {
            $root = url('');
            if (str_starts_with($root, 'http://') || str_starts_with($root, 'https://')) {
                return rtrim($root, '/');
            }
        }

        $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $dir = rtrim(str_replace('\\', '/', dirname($scriptName)), '/');

        return $scheme . '://' . $host . $dir;
    }

    /**
     * Logs email errors to storage/logs/email.log without exposing credentials.
     */
    private static function logError(?int $bookingId, string $recipient, string $type, string $message): void
    {
        $logDir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $logFile = $logDir . '/email.log';
        $timestamp = date('Y-m-d H:i:s');
        $entry = sprintf(
            "[%s] [Booking: %s] [Type: %s] [Recipient: %s] Error: %s%s",
            $timestamp,
            $bookingId !== null ? (string) $bookingId : 'N/A',
            $type,
            $recipient,
            $message,
            PHP_EOL
        );

        file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);
    }
}