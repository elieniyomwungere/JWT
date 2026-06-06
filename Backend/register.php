<?php
require_once "config.php";
require_once "csrf.php";

header('Content-Type: application/json');

try {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $csrfToken = $_POST["csrf_token"] ?? "";
        if (!validateCsrfToken($csrfToken)) {
            echo json_encode(["success" => false, "message" => "Invalid CSRF token."]);
            exit();
        }

        $email = trim($_POST["userEmail"] ?? "");
        $password = trim($_POST["userPass"] ?? "");
        $confirmPassword = trim($_POST["confirmPass"] ?? "");

        if (empty($email) || empty($password) || empty($confirmPassword)) {
            echo json_encode(["success" => false, "message" => "All fields are required."]);
            exit();
        } 
        if ($password !== $confirmPassword) {
            echo json_encode(["success" => false, "message" => "Passwords do not match."]);
            exit();
        } elseif (strlen($password) < 8) {
            echo json_encode(["success" => false, "message" => "Password must be at least 8 characters."]);
            exit();
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(["success" => false, "message" => "Invalid email format."]);
            exit();
        }

        $sql = "SELECT 1 FROM users WHERE email = :email LIMIT 1";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([":email" => $email]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result) {
            echo json_encode(["success" => false, "message" => "Email already used."]);
            exit();
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (email, password_hash, isActive) VALUES (:email, :password, :is_active)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ":email" => $email,
                ":password" => $hashedPassword,
                ":is_active" => 1
            ]);

            echo json_encode(["success" => true, "message" => "Registration successful", "redirect" => "login.html"]);
            exit();
        }
    }
} catch (PDOException $e) {
    error_log("Registration Error: " . $e->getMessage());
    echo json_encode(["success" => false, "message" => "An error occurred during registration. Please try again later."]);
    exit();
}
?>