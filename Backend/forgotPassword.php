<?php
require_once "config.php";
require_once "csrf.php";
require_once "vendor/autoload.php";

header('Content-Type: application/json');

use PHPMailer\PHPMailer\Exception;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $csrfToken = $_POST["csrf_token"] ?? "";
    if (!validateCsrfToken($csrfToken)) {
        echo json_encode(["success" => false, "message" => "Invalid CSRF token."]);
        exit();
    }

    $email = trim($_POST["userEmail"] ?? "");

    if (empty($email)) {
        echo json_encode(["success" => false, "message" => "Email is required."]);
        exit();
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Invalid email format."]);
        exit();
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([":email" => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                // Par mesure de sécurité, on retourne un message générique de succès
                echo json_encode(["success" => true, "message" => "If this account exists, a password reset link has been sent."]);
                exit();
            }

            $userId = $user["id"];
            $token = bin2hex(random_bytes(32));
            $hashedToken = hash('sha256', $token);
            $expiresAt = date("Y-m-d H:i:s", strtotime('+30 minutes'));

            $stmt = $pdo->prepare("DELETE FROM password_resets WHERE email = :email");
            $stmt->execute([":email" => $email]);

            // Correction de l'insertion en incluant le champ user_id obligatoire
            $stmt = $pdo->prepare("INSERT INTO password_resets (user_id, email, token, expires_at) VALUES (:user_id, :email, :token, :expires)");
            $stmt->execute([
                ":user_id" => $userId,
                ":email" => $email,
                ":token" => $hashedToken,
                ":expires" => $expiresAt
            ]);

            require_once "sendEmail.php";
            $baseUrl = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . 
                       '://' . $_SERVER['HTTP_HOST'] . '/JWT/Frontend';
            $resetLink = $baseUrl . "/resetPassword.html?token=" . $token;
            $subject = "Password Reset Request";
            $body = "Click the link to reset your password: 
            <a href='$resetLink'>$resetLink</a><br><br>
            This link will expire in 30 minutes.<br> 
            Please do not reply to this email.<br>
            If you did not request a password reset, please ignore this email.";

            if (!sendMail($email, $subject, $body)) {
                throw new Exception("Failed to send reset email.");
            }

            echo json_encode(["success" => true, "message" => "A password reset link has been sent to your email."]);
            exit();

        } catch (Exception $e) {
            error_log("Forgot Password Error: " . $e->getMessage());
            echo json_encode(["success" => false, "message" => "An error occurred while processing your request. Please try again later."]);
            exit();
        } catch (PDOException $e) {
            error_log("DB Forgot Password Error: " . $e->getMessage());
            echo json_encode(["success" => false, "message" => "A database error occurred. Please try again later."]);
            exit();
        }
    }
}
?>
