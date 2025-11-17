<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'trainer') {
    header("Location: trainer_login.php");
    exit();
}

include 'trainer_navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - Trainer</title>

    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #1d2671, #c33764);
            color: #fff;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 75%;
            margin: 80px auto;
            padding: 35px;
            background: rgba(255, 255, 255, 0.12);
            border-radius: 25px;
            box-shadow: 0 0 15px rgba(0,0,0,0.3);
            backdrop-filter: blur(10px);
        }

        h1 {
            text-align: center;
            font-size: 32px;
        }

        h2 {
            margin-top: 25px;
            font-size: 22px;
        }

        p, li {
            font-size: 16px;
            line-height: 1.6;
        }

        ul {
            margin-left: 25px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>About Our Gym</h1>
    <p>
        Our gym aims to provide a professional, organised and motivating environment not only for members,
        but also for trainers. We believe trainers play a key role in shaping the fitness journey of every member.
        This system helps trainers work more efficiently and maintain high standards of training.
    </p>

    <h2>What the Gym Offers to Trainers</h2>
    <ul>
        <li>Organised system to view and manage assigned members</li>
        <li>Supportive and professional work environment</li>
        <li>Well-maintained equipment for safe training sessions</li>
        <li>Clear communication flow with gym administration</li>
        <li>Opportunities to grow as a fitness professional</li>
    </ul>

    <h2>Role of Trainers in Our Gym</h2>
    <p>
        Trainers help members understand their workouts, maintain correct posture, and stay motivated.
        They play a vital part in guiding members toward their goals with patience, consistency, and expertise.
    </p>

    <h2>Gym Mission & Values</h2>
    <ul>
        <li>To provide professional-quality training to every member</li>
        <li>To maintain a safe and disciplined workout environment</li>
        <li>To promote teamwork and respect between members and trainers</li>
        <li>To help trainers continuously improve their training quality</li>
    </ul>

    <h2>Terms & Conditions for Trainers</h2>
    <ul>
        <li>Trainers must maintain professionalism with all members</li>
        <li>Attendance should be marked honestly and fairly</li>
        <li>Member details must be kept confidential</li>
        <li>The gym may reassign members as required</li>
        <li>Trainers must follow gym rules and safety guidelines</li>
    </ul>

</div>

</body>
</html>
