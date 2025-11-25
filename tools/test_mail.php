<?php
/**
 * Quick SMTP/PHPMailer test script for the project.
 * Usage: php .\tools\test_mail.php
 */
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/config/config.php';

echo "Using PHP " . PHP_VERSION . "\n";

if(empty($config['smtp_host'])) {
    echo "smtp_host is empty in app/config/config.php. Please set SMTP credentials before testing.\n";
    exit(1);
}

if( ! class_exists('\\PHPMailer\\PHPMailer\\PHPMailer') ) {
    echo "PHPMailer not found in vendor. Run: composer require phpmailer/phpmailer\n";
    exit(1);
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$to = isset($argv[1]) ? $argv[1] : (isset($config['smtp_from']) && !empty($config['smtp_from']) ? $config['smtp_from'] : null);
if(empty($to)) {
    echo "No recipient specified. Provide an email as the first argument or set smtp_from in config.\n";
    echo "Example: php .\\tools\\test_mail.php you@example.com\n";
    exit(1);
}

$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = $config['smtp_host'];
    $mail->SMTPAuth = !empty($config['smtp_auth']);
    $mail->Username = $config['smtp_user'] ?? '';
    $mail->Password = $config['smtp_pass'] ?? '';
    if(!empty($config['smtp_secure'])) $mail->SMTPSecure = $config['smtp_secure'];
    $mail->Port = !empty($config['smtp_port']) ? (int)$config['smtp_port'] : 587;

    $from = !empty($config['smtp_from']) ? $config['smtp_from'] : $mail->Username;
    $fromName = !empty($config['smtp_from_name']) ? $config['smtp_from_name'] : 'Test';
    $mail->setFrom($from, $fromName);
    $mail->addAddress($to);

    $mail->Subject = 'Test email from Hotel Booking System';
    $mail->Body = 'This is a test email sent by tools/test_mail.php';

    $mail->send();
    echo "OK - mail sent to {$to}\n";
} catch (Exception $e) {
    echo "PHPMailer Exception: " . $mail->ErrorInfo . "\n";
}

?>
