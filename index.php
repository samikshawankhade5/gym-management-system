<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gym Management System</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #1d2671, #c33764);
        color: white;
        text-align: center;
        margin: 0;
        padding: 0;
    }

    .container {
        margin-top: 80px;
    }

    h1 {
        font-size: 40px;
        margin-bottom: 10px;
    }

    p {
        font-size: 18px;
        color: #eee;
        max-width: 600px;
        margin: 0 auto 30px;
    }

    .role-box {
        display: flex;
        justify-content: center;
        gap: 40px;
        flex-wrap: wrap;
    }

    .role {
        background: rgba(255, 255, 255, 0.1);
        padding: 50px 40px;
        border-radius: 10px;
        transition: 0.3s;
        cursor: pointer;
    }

    .role:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: scale(1.05);
    }

    a {
        text-decoration: none;
        color: white;
        font-weight: 600;
    }
</style>
</head>
<body>
    <div class="container">
        <img src="images/fitness.jpeg" alt="Gym Image" width="150" style="border-radius: 15px; margin: 20px 0;">

        <h1>Welcome to Fitness Hub Unisex Gym</h1>
        <p>Your complete fitness management system : train smart, stay strong!</p>

        <div class="role-box">
            <div class="role"><a href="admin_login.php">Admin Login</a></div>
            <div class="role"><a href="trainer_login.php">Trainer Login</a></div>
            <div class="role"><a href="member_login.php">Member Login</a></div>
        </div>
    </div>
        <img src="images/counter.jpg" alt="Gym Image" width="300" style="border-radius: 15px; margin: 20px 0;">

    <img src="images/gym.jpeg" alt="Gym Image" width="300" style="border-radius: 15px; margin: 20px 0;">
    <img src="images/dumbell.jpg" alt="Gym Image" width="300" style="border-radius: 15px; margin: 20px 0;">
    <img src="images/cardio.jpg" alt="Gym Image" width="300" style="border-radius: 15px; margin: 20px 0;">
    
    
    <footer>
  
  <p>&copy; 2025 Fitness Hub Gym Management System</p>
</footer>


</body>
</html>
