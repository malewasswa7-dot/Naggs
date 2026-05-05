<?php
session_start();
include "../db.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = mysqli_real_escape_string($conn, trim($_POST["username"]));
    $password = trim($_POST["password"]);

    if (!empty($username) && !empty($password)) {

        $query = mysqli_query(
            $conn,
            "SELECT * FROM admins WHERE username='$username' LIMIT 1"
        );

        if ($query && mysqli_num_rows($query) == 1) {

            $admin = mysqli_fetch_assoc($query);

            if (password_verify($password, $admin["password"])) {

                $_SESSION["admin"] = $admin["username"];

                header("Location: dashboard.php");
                exit();

            } else {
                $error = "Incorrect password.";
            }

        } else {
            $error = "Admin account not found.";
        }

    } else {
        $error = "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:Arial, sans-serif;
            background:#f4f4f4;
            display:flex;
            justify-content:center;
            align-items:center;
            min-height:100vh;
        }

        .login-box{
            background:white;
            width:400px;
            padding:40px;
            border-radius:10px;
            box-shadow:0 4px 15px rgba(0,0,0,0.1);
        }

        .login-box h2{
            text-align:center;
            margin-bottom:25px;
            color:#087a34;
        }

        .error{
            background:#ffe5e5;
            color:#cc0000;
            padding:12px;
            margin-bottom:20px;
            border-radius:5px;
            text-align:center;
        }

        label{
            display:block;
            margin-bottom:8px;
            font-weight:bold;
        }

        input{
            width:100%;
            padding:12px;
            margin-bottom:20px;
            border:1px solid #ccc;
            border-radius:5px;
            outline:none;
        }

        input:focus{
            border-color:#087a34;
        }

        button{
            width:100%;
            padding:14px;
            background:#087a34;
            color:white;
            border:none;
            border-radius:5px;
            font-size:16px;
            cursor:pointer;
        }

        button:hover{
            background:#065b27;
        }

        .back-link{
            text-align:center;
            margin-top:20px;
        }

        .back-link a{
            text-decoration:none;
            color:#087a34;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>Admin Login</h2>

    <?php if(!empty($error)){ ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

    </form>

    <div class="back-link">
        <a href="../index.php">← Back to Website</a>
    </div>
</div>

<script src="../js/script.js"></script>
</body>
</html>