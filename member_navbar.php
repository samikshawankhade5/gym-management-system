<?php
//session_start();
if (!isset($_SESSION['member_id'])) {
    header("Location: member_login.php");
    exit();
}
?>
<div class="navbar">
  <h2>Member Panel</h2>
  <ul>
      <li><a href="member_dashboard.php">Dashboard</a></li>
      <li><a href="view_workout_plan.php">Workout Plan</a></li>
      <li><a href="view_diet_plan.php">Diet Plan</a></li>
      <li><a href="member_payment.php">Payments</a></li>
      <li><a href="about_member.php">About Us</a></li>
      <li><a href="edit_member_profile.php">Manage Profile</a></li>

  </ul>  
  <form action="member_logout.php" method="post" style="margin: 0;">
      <button type="submit" class="logout-btn">Logout</button>
  </form>
</div>

<style>
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: rgba(255,255,255,0.1);
  backdrop-filter: blur(10px);
  padding: 15px 40px;
  border-radius: 12px;
  box-shadow: 0 0 10px rgba(0,0,0,0.3);
  margin: 15px;
}

.navbar h2 {
  margin: 0;
  color: #fff;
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
  font-weight: 500;
}

.navbar ul li a:hover {
  color: #a5b4fc;
}

.logout-btn {
  background: #ff4b5c;
  color: white;
  border: none;
  padding: 8px 16px;
  border-radius: 8px;
  cursor: pointer;
  font-weight: bold;
}

.logout-btn:hover {
  background: #ff6b6b;
}
</style>
