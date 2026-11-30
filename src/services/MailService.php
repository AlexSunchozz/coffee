<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

defined('COFFEE_PRIVATE') || exit;

final class MailService
{
    public function send(string $subject, string $message): void
    {
        require_once COFFEE_PRIVATE . '/vendor/autoload.php';
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host = coffee_env('SMTP_HOST');
        $mail->Port = (int) coffee_env('SMTP_PORT', '587');
        $mail->SMTPAuth = true;
        $mail->Username = coffee_env('SMTP_USERNAME');
        $mail->Password = coffee_env('SMTP_PASSWORD');
        $mail->SMTPSecure = match (coffee_env('SMTP_ENCRYPTION', 'tls')) {
            'tls' => PHPMailer::ENCRYPTION_STARTTLS,
            'ssl' => PHPMailer::ENCRYPTION_SMTPS,
            default => throw new RuntimeException('Unsupported SMTP encryption'),
        };

        if ($mail->Host === '' || $mail->Port < 1 || $mail->Port > 65535 || $mail->Username === '' || $mail->Password === '') {
            throw new RuntimeException('SMTP configuration is incomplete');
        }

        $mail->Timeout = 8;
        $mail->getSMTPInstance()->Timelimit = 8;
        $mail->CharSet = PHPMailer::CHARSET_UTF8;
        $mail->setFrom(coffee_env('MAIL_FROM'), coffee_env('MAIL_FROM_NAME'));
        $mail->addAddress(coffee_env('MAIL_RECIPIENT'));
        $mail->Subject = $subject;
        $mail->Body = $message;
        $mail->send();
    }
}
