<div class="navbar">
  <div class="nav-left">
    <h2>Admin Panel</h2>
  </div>

  <ul class="nav-links">
      <li><a href="admin_dashboard.php">Dashboard</a></li>
      <li><a href="view_members.php">Members</a></li>
      <li><a href="view_trainers.php">Trainers</a></li>
      <li><a href="view_plan.php">Plans</a></li>
      <li><a href="view_payments.php">Payments</a></li>
      <li><a href="view_assigned_plan.php">Assigned Plans</a></li>
      <li><a href="view_assigned_trainers.php">Assigned Trainers</a></li>
      <li><a href="admin_view_trainer_attendance.php">Trainer Attendance</a></li>
      <li><a href="view_trainer_salary.php">Trainer Salary</a></li>
      <li><a href="reports.php">Reports</a></li>
  </ul>  

  <div class="nav-right">
    <form action="logout.php" method="post">
        <button type="submit" class="logout-btn">Logout</button>
    </form>
  </div>
</div>

<style>
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(12px);
  padding: 18px 40px;
  border-radius: 16px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
  margin: 15px 20px;
  flex-wrap: wrap;
  gap: 15px;
}

.nav-left h2 {
  color: #fff;
  font-size: 1.6rem;
  font-weight: 600;
  margin: 0;
  letter-spacing: 0.5px;
}

.nav-links {
  list-style: none;
  display: flex;
  gap: 30px;
  margin: 0;
  padding: 0;
  flex-wrap: wrap;
  justify-content: center;
  flex: 1;
}

.nav-links li a {
  color: #fff;
  text-decoration: none;
  font-weight: 500;
  transition: 0.3s;
  padding: 8px 12px;
  border-radius: 8px;
}

.nav-links li a:hover {
  background: rgba(255, 255, 255, 0.15);
  color: #a5b4fc;
}

.logout-btn {
  background: #ff4b5c;
  border: none;
  color: white;
  padding: 10px 20px;
  border-radius: 10px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.3s;
  letter-spacing: 0.5px;
}

.logout-btn:hover {
  background: #ff6b6b;
}

@media (max-width: 1100px) {
  .navbar {
    flex-direction: column;
    text-align: center;
  }

  .nav-links {
    justify-content: center;
    gap: 18px;
  }

  .logout-btn {
    margin-top: 10px;
  }
}
</style>
