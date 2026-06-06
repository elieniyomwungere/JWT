<?php
require_once "config.php";
require_once "csrf.php";

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $csrfToken = $_POST["csrf_token"] ?? "";
    if (!validateCsrfToken($csrfToken)) {
        echo json_encode(["success" => false, "message" => "Invalid CSRF token."]);
        exit();
    }

    $token = $_POST["token"] ?? "";
    $newPassword = trim($_POST["newPass"] ?? "");
    $confirmNewPassword = trim($_POST["confirmNewPass"] ?? "");

    if (empty($token)) {
        echo json_encode(["success" => false, "message" => "Invalid request: Token is missing."]);
        exit();
    }

    if (empty($newPassword) || empty($confirmNewPassword)) {
        echo json_encode(["success" => false, "message" => "All fields are required."]);
        exit();
    } elseif (strlen($newPassword) < 8) {
        echo json_encode(["success" => false, "message" => "Password must be at least 8 characters."]);
        exit();
    } elseif ($newPassword !== $confirmNewPassword) {
        echo json_encode(["success" => false, "message" => "Passwords do not match."]);
        exit();
    } else {
        try {
            $hashedToken = hash('sha256', $token);
            $sql = "SELECT user_id FROM password_resets WHERE token = :token AND expires_at > NOW() LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([":token" => $hashedToken]);
            $resetRequest = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$resetRequest) {
                echo json_encode(["success" => false, "message" => "Invalid or expired reset token."]);
                exit();
            }

            $userId = $resetRequest["user_id"];
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            $pdo->beginTransaction();

            $stmt = $pdo->prepare("UPDATE users SET password_hash = :password_hash WHERE id = :id");
            $stmt->execute([":password_hash" => $hashedPassword, ":id" => $userId]);

            $stmt = $pdo->prepare("DELETE FROM password_resets WHERE token = :token");
            $stmt->execute([":token" => $hashedToken]);

            $pdo->commit();

            echo json_encode(["success" => true, "message" => "Your password has been reset successfully. You can now login.", "redirect" => "login.html"]);
            exit();
            
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            error_log("Reset Password Error: " . $e->getMessage());
            echo json_encode(["success" => false, "message" => "A database error occurred. Please try again later."]);
            exit();
        }
    }
}
?>
