<?php
session_start();
include 'db.php';

if (!isset($_SESSION['member_id'])) {
    header("Location: member_login.php");
    exit();
}

include 'member_navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>About Us - Member</title>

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
        Our gym is built with one goal — to provide a fitness environment where every member feels motivated,
        supported, and guided. We focus on balanced fitness, personalised training, and a comfortable workout
        experience for people of all fitness levels.
    </p>

    <h2>What We Provide</h2>
    <ul>
        <li>Certified and experienced trainers</li>
        <li>Personalized workout and diet plans</li>
        <li>Cardio, strength training, and functional workout zones</li>
        <li>Clean, spacious, and fully maintained workout area</li>
        <li>Modern gym equipment and safety tools</li>
        <li>Friendly and encouraging gym environment</li>
    </ul>

    <h2>How We Support Our Members</h2>
    <p>
        Every member receives complete guidance based on their fitness goals whether it's weight loss,
        muscle gain, strength building, flexibility or general fitness. Our trainers track progress and
        help members stay consistent.
    </p>

    <h2>Gym Mission & Vision</h2>
    <ul>
        <li>To make fitness accessible and enjoyable for everyone</li>
        <li>To guide members with safe, effective and personalized workouts</li>
        <li>To create a positive atmosphere where members can grow physically and mentally</li>
    </ul>

    <h2>Terms & Conditions for Members</h2>
    <ul>
        <li>Members must follow safety instructions and gym rules</li>
        <li>Payments once made are non-refundable</li>
        <li>Members should respect gym equipment and trainers</li>
        <li>Personal details provided must be correct and updated</li>
        <li>Any misuse of gym facilities may lead to termination of membership</li>
    </ul>

</div>

</body>
</html>
