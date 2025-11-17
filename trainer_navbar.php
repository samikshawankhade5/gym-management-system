<?php
// no extra PHP needed
?>
<div class="navbar">
  <h2>Trainer Panel</h2>
  <ul>
    <li><a href="trainer_dashboard.php">Dashboard</a></li>
    <li><a href="trainer_profile.php">Profile</a></li>
    <li><a href="trainer_attendance.php">Attendance</a></li>
    <li><a href="trainer_members.php">Members</a></li>
       <li><a href="about_trainer.php">About Us</a></li>

  </ul>
  <form action="trainer_logout.php" method="post" class="logout-form">
    <button type="submit" class="logout-btn">Logout</button>
  </form>
</div>

<style>
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    padding: 10px 25px;
    border-radius: 10px;
    margin: 15px;
}

.navbar h2 {
    color: #fff;
    margin: 0;
}

.navbar ul {
    list-style: none;
    display: flex;
    gap: 25px;
    margin: 0;
    padding: 0;
}

.navbar ul li a {
    color: #fff;
    text-decoration: none;
}

.logout-form {
    margin: 0;
}

.logout-btn {
    background-color: #ff5c5c;
    color: #fff;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.logout-btn:hover {
    background-color: #ff3838;
}
</style>
