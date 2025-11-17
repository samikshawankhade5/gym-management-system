<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']); // phone number as password

    $sql = "SELECT * FROM users WHERE email = '$email' AND LOWER(role) = 'trainer'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $trainer_id = $row['reference_id'];

        $checkTrainer = $conn->query("SELECT * FROM trainers WHERE trainer_id = '$trainer_id'");

        if ($checkTrainer && $checkTrainer->num_rows > 0) {
            $trainer = $checkTrainer->fetch_assoc();

            if ($password === $trainer['phone']) {
                $_SESSION['email'] = $row['email'];
                $_SESSION['role'] = 'trainer';
                $_SESSION['reference_id'] = $trainer_id;
                $_SESSION['trainer_name'] = $trainer['name'];

                header("Location: trainer_dashboard.php");
                exit();
            } else {
                echo "<script>alert('❌ Invalid password. Use your phone number as password.');</script>";
            }
        } else {
            echo "<script>alert('❌ Trainer record not found in trainers table.');</script>";
        }
    } else {
        echo "<script>alert('❌ Trainer not found. Please check your email.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Trainer Login</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1d2671, #c33764);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: white;
        }
        .login-container {
            background: rgba(255,255,255,0.1);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            width: 350px;
            text-align: center;
            backdrop-filter: blur(12px);
        }
        label { display: block; margin-top: 10px; text-align: left; }
        input {
            width: 100%; padding: 10px; margin-top: 5px;
            border-radius: 8px; border: none;
        }
        button {
            width: 100%; padding: 10px; margin-top: 20px;
            background: #6a11cb; border: none; color: white;
            border-radius: 8px; cursor: pointer; font-weight: bold;
        }
        button:hover { background: #2575fc; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Trainer Login</h2>
        <form method="POST">
            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password (Phone Number)</label>
            <input type="password" name="password" required>

            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>
