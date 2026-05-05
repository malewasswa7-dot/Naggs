<?php
include "db.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $fullname = mysqli_real_escape_string($conn,$_POST["fullname"]);
    $email = mysqli_real_escape_string($conn,$_POST["email"]);
    $phone = mysqli_real_escape_string($conn,$_POST["phone"]);
    $subject = mysqli_real_escape_string($conn,$_POST["subject"]);
    $message = mysqli_real_escape_string($conn,$_POST["message"]);

    $query = "INSERT INTO contact_messages
    (fullname,email,phone,subject,message)
    VALUES
    ('$fullname','$email','$phone','$subject','$message')";

    mysqli_query($conn,$query);

    header("Location: contact.php?success=1");
    exit();
}
?>