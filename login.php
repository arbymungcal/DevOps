<?php
session_start();
require_once "admin/db.php";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // ⚠️ plain-text check (OK for now)
        if ($password === $user['password']) {

            if ($user['role'] === 'admin') {
                $_SESSION['admin'] = $user['id'];
                header("Location: admin/cms.php");
                exit();
            }

            if ($user['role'] === 'student') {
                $_SESSION['student'] = $user['id'];
                header("Location: student/index.php");
                exit();
            }

        } else {
            echo "❌ Wrong password";
        }

    } else {
        echo "❌ User not found";
    }
}
