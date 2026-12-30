<?php
session_start();
include("../config/database.php");

$action = $_GET['action'] ?? '';

if ($action == "register") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (full_name, email, password_hash)
            VALUES (?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);

    if (mysqli_stmt_execute($stmt)) {
        echo "Registration successful!";
    } else {
        echo "Registration failed!";
    }

}

elseif ($action == "login") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        echo "Login successful!";
    } else {
        echo "Invalid email or password!";
    }

}

elseif ($action == "contact") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact_messages
            (full_name, email, subject, message)
            VALUES (?, ?, ?, ?)";

    $subject = "Website enquiry";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss",
        $name, $email, $subject, $message);

    if (mysqli_stmt_execute($stmt)) {
        echo "Message submitted successfully!";
    } else {
        echo "Message submission failed!";
    }

}

else {
    echo "Invalid action!";
}

mysqli_close($conn);
?>