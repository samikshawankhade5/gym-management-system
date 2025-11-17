<?php
session_start();
include 'db.php';

// Redirect if not logged in
if (!isset($_SESSION['member_id'])) {
    header("Location: member_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Workout Plans</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #1d2671, #c33764);
        margin: 0;
        padding: 0;
        color: #fff;
    }

    .container {
        width: 85%;
        margin: 60px auto;
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 0 15px rgba(0,0,0,0.4);
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
    }

    .plan {
        background: rgba(255, 255, 255, 0.08);
        margin-bottom: 15px;
        border-radius: 10px;
        overflow: hidden;
    }

    .plan-header {
        background: rgba(255,255,255,0.15);
        padding: 15px;
        font-size: 18px;
        font-weight: 600;
       
        transition: 0.3s;
    }

    

    .plan-content {
        display: none;
        padding: 20px;
        background: rgba(0, 0, 0, 0.2);
        border-top: 1px solid rgba(255,255,255,0.1);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        color: #fff;
        margin-top: 10px;
    }

    th, td {
        border: 1px solid rgba(255,255,255,0.2);
        padding: 10px;
        text-align: center;
    }

    th {
        background: rgba(255,255,255,0.2);
    }

    p {
        margin-bottom: 10px;
    }

    .navbar {
        background: rgba(0, 0, 0, 0.2);
        padding: 10px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .navbar h2 {
        margin: 0;
    }

    .navbar a {
        color: #fff;
        text-decoration: none;
        margin-left: 20px;
        font-weight: bold;
    }

</style>
</head>
<body>

<?php include 'member_navbar.php'; ?>

<div class="container">
    <h2>Workout Plans</h2>

    <!-- Beginner -->
    <div class="plan">
        <div class="plan-header" onclick="togglePlan('beginner')">
            🏋️ Beginner: 3-Day Full Body
        </div>
        <div class="plan-content" id="beginner">
            <p>Perfect for beginners starting their fitness journey.</p>
            <table>
                <tr><th>Exercise</th><th>Sets</th><th>Reps</th></tr>
                <tr><td>Bodyweight Squats</td><td>3</td><td>12-15</td></tr>
                <tr><td>Push-Ups</td><td>3</td><td>10-12</td></tr>
                <tr><td>Plank</td><td>3</td><td>30 sec hold</td></tr>
                <tr><td>Walking Lunges</td><td>3</td><td>10 per leg</td></tr>
                <tr><td>Jump Rope</td><td>3</td><td>1 min</td></tr>
            </table>
        </div>
    </div>

    <!-- Intermediate -->
    <div class="plan">
        <div class="plan-header" onclick="togglePlan('intermediate')">
            ⚡ Intermediate: 4-Day Upper/Lower Split
        </div>
        <div class="plan-content" id="intermediate">
            <p>For those looking to gain strength and build lean muscle.</p>
            <table>
                <tr><th>Day</th><th>Workout Focus</th></tr>
                <tr><td>Day 1</td><td>Upper (Push): Chest, Shoulders, Triceps</td></tr>
                <tr><td>Day 2</td><td>Lower: Quads, Hamstrings, Glutes</td></tr>
                <tr><td>Day 3</td><td>Rest or Cardio</td></tr>
                <tr><td>Day 4</td><td>Upper (Pull): Back, Biceps</td></tr>
                <tr><td>Day 5</td><td>Legs & Core</td></tr>
            </table>
        </div>
    </div>

    <!-- Advanced -->
    <div class="plan">
        <div class="plan-header" onclick="togglePlan('advanced')">
            🔥 Advanced: 5–6 Day Split
        </div>
        <div class="plan-content" id="advanced">
            <p>For experienced lifters focused on performance and aesthetics.</p>
            <table>
                <tr><th>Day</th><th>Workout Focus</th></tr>
                <tr><td>Monday</td><td>Chest & Triceps</td></tr>
                <tr><td>Tuesday</td><td>Back & Biceps</td></tr>
                <tr><td>Wednesday</td><td>Legs (Quads, Hamstrings, Calves)</td></tr>
                <tr><td>Thursday</td><td>Shoulders & Abs</td></tr>
                <tr><td>Friday</td><td>Full Body Strength</td></tr>
                <tr><td>Saturday</td><td>Cardio / Active Recovery</td></tr>
                <tr><td>Sunday</td><td>Rest</td></tr>
            </table>
        </div>
    </div>
</div>

<script>
function togglePlan(id) {
    const content = document.getElementById(id);
    content.style.display = content.style.display === "block" ? "none" : "block";
}
</script>

</body>
</html>
