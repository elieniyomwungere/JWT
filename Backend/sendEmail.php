<?php
require_once "vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

/**
 * Envoie un email via SMTP en utilisant la configuration de env.php
 *
 * @param string $to L'adresse email du destinataire
 * @param string $subject Le sujet de l'email
 * @param string $body Le contenu de l'email
 * @param bool $isHtml Définit si le contenu est du HTML ou du texte brut
 * @return bool Retourne true en cas de succès, false sinon
 */
function sendMail($to, $subject, $body, $isHtml = true) {
    try {
        $config = require "env.php";

        $mail = new PHPMailer(true);

        // Configuration du serveur SMTP
        $mail->isSMTP();
        $mail->Host       = $config['SMTP_HOST'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['SMTP_USER'];
        $mail->Password   = $config['SMTP_PASS'];
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $config['SMTP_PORT'];

        // Destinataires
        $mail->setFrom($config['SMTP_FROM'], $config['SMTP_FROM_NAME']);
        $mail->addAddress($to);

        // Contenu
        $mail->isHTML($isHtml);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Email Send Error: " . $e->getMessage());
        return false;
    }
}
?>
