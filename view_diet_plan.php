<?php
session_start();
include 'db.php';
 include 'member_navbar.php'; 
//  Same session key used in member_dashboard.php
if (!isset($_SESSION['member_id'])) {
    header("Location: member_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Diet Plan</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #1d2671, #c33764);
            color: #fff;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 90%;
            max-width: 900px;
            margin: 60px auto;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
        }

        h1, h2 {
            text-align: center;
        }

        h1 {
            margin-bottom: 15px;
        }

        h2 {
            margin-top: 30px;
            color: #ffcccc;
        }

        p, li {
            line-height: 1.6;
        }

        ul {
            margin-left: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: rgba(255,255,255,0.05);
        }

        table, th, td {
            border: 1px solid rgba(255,255,255,0.2);
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background: rgba(255,255,255,0.15);
        }

        .tip {
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.1);
            padding: 12px;
            border-radius: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>


<div class="container">
    <h1>🥗 Healthy Diet Plan</h1>
    <p style="text-align:center;">A simple, balanced plan designed to help members maintain fitness and energy.</p>

    <h2>Core Nutrition Principles</h2>
    <ul>
        <li>Eat fresh fruits and vegetables daily for vitamins and fiber.</li>
        <li>Include a source of protein in every meal — eggs, chicken, fish, paneer, tofu, or lentils.</li>
        <li>Prefer whole grains like oats, brown rice, and wheat chapati instead of refined products.</li>
        <li>Drink 8–10 glasses of water daily.</li>
        <li>Limit sugar, fried foods, and excess salt.</li>
    </ul>

    <h2>Diet Focus by Goal</h2>
    <table>
        <tr>
            <th>Goal</th>
            <th>Calories</th>
            <th>Macronutrient Focus</th>
            <th>Summary</th>
        </tr>
        <tr>
            <td><b>Fat gain</b></td>
            <td>Calorie Deficit</td>
            <td>High Protein, Moderate Carbs</td>
            <td>Eat smaller meals every 3–4 hours. Avoid sugary snacks.</td>
        </tr>
        <tr>
            <td><b>Muscle Gain</b></td>
            <td>Calorie Surplus</td>
            <td>High Protein, High Carbs</td>
            <td>Increase portion sizes. Eat protein after workouts.</td>
        </tr>
        <tr>
            <td><b>Maintenance</b></td>
            <td>Balanced Intake</td>
            <td>Moderate All Macros</td>
            <td>Eat balanced meals and adjust portions as needed.</td>
        </tr>
    </table>

    <h2>🍳 Sample Indian Diet Plan (for Gym Members)</h2>

    <ul>
        <li><b>Early Morning:</b> Warm water with lemon or green tea</li>
        <li><b>Breakfast:</b> Oats or poha with boiled eggs or milk + banana</li>
        <li><b>Mid-Morning Snack:</b> A handful of almonds or fruit (apple/orange)</li>
        <li><b>Lunch:</b> Brown rice or chapati with dal, veggies, and chicken/fish/paneer</li>
        <li><b>Evening Snack:</b> Protein shake or sprouts salad</li>
        <li><b>Dinner:</b> Grilled chicken/fish or paneer with boiled vegetables and soup</li>
        <li><b>Before Bed:</b> Warm milk with turmeric</li>
    </ul>

    <h2>💧 Hydration & Lifestyle Tips</h2>
    <ul>
        <li>Carry a water bottle and sip throughout the day.</li>
        <li>Get at least 7 hours of sleep daily for recovery.</li>
        <li>Have cheat meals once a week to stay consistent.</li>
        <li>Avoid eating heavy meals right before bed.</li>
    </ul>

    <div class="tip">
        💡 <b>Pro Tip:</b> Stick to a routine. Consistency matters more than perfection.  
        Combine this diet with your workout plan for best results!
    </div>
</div>

</body>
</html>
