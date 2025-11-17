<?php
include 'db.php';
include 'navbar.php';

// Handle filter inputs
$where = "1"; // base condition (always true, so we can append AND clauses)

if (!empty($_GET['trainer_id'])) {
    $trainer_id = $conn->real_escape_string($_GET['trainer_id']);
    $where .= " AND t.trainer_id = '$trainer_id'";
}

if (!empty($_GET['month'])) {
    $month = $conn->real_escape_string($_GET['month']); // Format: YYYY-MM
    $where .= " AND DATE_FORMAT(ta.date, '%Y-%m') = '$month'";
}

// Fetch trainers for dropdown
$trainerList = $conn->query("SELECT trainer_id, name FROM trainers");

// Fetch attendance records (LEFT JOIN ensures all trainers show even if no attendance yet)
$sql = "
SELECT t.trainer_id, t.name, ta.date, ta.status
FROM trainers t
LEFT JOIN trainer_attendance ta 
    ON t.trainer_id = ta.trainer_id
WHERE $where
ORDER BY ta.date DESC";

$result = $conn->query($sql);

// Check for query errors
if (!$result) {
    die('Query Error: ' . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Trainer Attendance Records</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #1d2671, #c33764);
        color: #fff;
        margin: 0;
        padding: 0;
        min-height: 100vh;
        text-align: center;
    }

    h2 {
        margin-top: 80px;
        color: #ffdf6c;
    }

    .filter-form {
        margin: 20px auto;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        padding: 20px;
        border-radius: 15px;
        display: inline-block;
    }

    select, input[type="month"], button {
        padding: 8px;
        border-radius: 8px;
        border: none;
        margin: 5px;
        font-family: inherit;
    }

    button {
        background: #00c6ff;
        color: white;
        cursor: pointer;
        font-weight: bold;
        transition: 0.3s;
    }

    button:hover {
        background: #00a2e8;
    }

    .clear-btn {
        background: #dc3545;
    }

    .clear-btn:hover {
        background: #b52b3b;
    }

    table {
        margin: 30px auto;
        border-collapse: collapse;
        width: 90%;
        background: rgba(255,255,255,0.1);
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        border-bottom: 1px solid rgba(255,255,255,0.2);
        padding: 10px;
        text-align: left;
    }

    th {
        color: #ffdf6c;
    }

    td {
        color: #fff;
    }

    tr:hover {
        background: rgba(255,255,255,0.05);
    }

</style>
</head>
<body>

<h2>Trainer Attendance Records</h2>

<form method="GET" class="filter-form">
    <label>Trainer:</label>
    <select name="trainer_id">
        <option value="">All Trainers</option>
        <?php
        if ($trainerList->num_rows > 0) {
            while ($t = $trainerList->fetch_assoc()) {
                $selected = (isset($_GET['trainer_id']) && $_GET['trainer_id'] == $t['trainer_id']) ? 'selected' : '';
                echo "<option value='{$t['trainer_id']}' $selected>{$t['name']}</option>";
            }
        }
        ?>
    </select>

    <label>Month:</label>
    <input type="month" name="month" value="<?php echo $_GET['month'] ?? ''; ?>">

    <button type="submit">Filter</button>
    <a href="admin_view_trainer_attendance.php"><button type="button" class="clear-btn">Clear Filter</button></a>
</form>

<table>
  <tr>
    <th>ID</th>
    <th>Trainer Name</th>
    <th>Date</th>
    <th>Status</th>
  </tr>
  <?php
  if ($result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
          $date = $row['date'] ?? '-';
          $status = $row['status'] ?? 'Not Marked';
          echo "<tr>
                <td>{$row['trainer_id']}</td>
                <td>{$row['name']}</td>
                <td>{$date}</td>
                <td>{$status}</td>
                </tr>";
      }
  } else {
      echo "<tr><td colspan='4'>No attendance records found.</td></tr>";
  }
  ?>
</table>

</body>
</html>
