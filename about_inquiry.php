<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = mysqli_real_escape_string($conn, $_POST["fullname"]);
    $phone = mysqli_real_escape_string($conn, $_POST["phone"]);
    $email = mysqli_real_escape_string($conn, $_POST["email"]);
    $inquiry_type = mysqli_real_escape_string($conn, $_POST["inquiry_type"]);
    $message = mysqli_real_escape_string($conn, $_POST["message"]);

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS inquiries (
        id INT AUTO_INCREMENT PRIMARY KEY,
        fullname VARCHAR(255),
        phone VARCHAR(50),
        email VARCHAR(255),
        inquiry_type VARCHAR(100),
        message TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    mysqli_query($conn, "INSERT INTO inquiries 
        (fullname, phone, email, inquiry_type, message)
        VALUES 
        ('$fullname', '$phone', '$email', '$inquiry_type', '$message')
    ");

    header("Location: about.php?success=1");
    exit();
}
?>