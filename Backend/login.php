<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Strict');
require_once "config.php";
require_once "csrf.php";

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $csrfToken = $_POST["csrf_token"] ?? "";
    if (!validateCsrfToken($csrfToken)) {
        echo json_encode(["success" => false, "message" => "Invalid CSRF token."]);
        exit();
    }

    $email = trim($_POST["userEmail"] ?? "");
    $password = trim($_POST["userPass"] ?? "");

    if (empty($email) || empty($password)) {
        echo json_encode(["success" => false, "message" => "All fields are required."]);
        exit();
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Invalid email format."]);
        exit();
    } else {
        try {
            $sql = "SELECT id, password_hash FROM users WHERE email = :email LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([":email" => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user["password_hash"])) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $user["id"];
                
                echo json_encode(["success" => true, "message" => "Login successful", "redirect" => "../Backend/dashboard.php"]);
                exit();
            } else {
                echo json_encode(["success" => false, "message" => "Invalid email or password."]);
                exit();
            }
        } catch (PDOException $e) {
            error_log("Login Error: " . $e->getMessage());
            echo json_encode(["success" => false, "message" => "An error occurred during login. Please try again later."]);
            exit();
        }
    }
}
?>
