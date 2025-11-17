<?php
session_start();
include 'db.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] != 'trainer') {
    header("Location: trainer_login.php");
    exit();
}

$trainer_id = $_SESSION['reference_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $specialization = $_POST['specialization'];
    $email = $_POST['email'];

    $profile_pic_sql = "";

    /* ------------------ HANDLE IMAGE UPLOAD ------------------ */
    if (!empty($_FILES['profile_picture']['name'])) {

        $target_dir = "uploads/trainers/";

        // create folder if missing
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_name = basename($_FILES["profile_picture"]["name"]);
        $file_tmp = $_FILES["profile_picture"]["tmp_name"];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array($file_ext, $allowed)) {
            // rename file to avoid conflict
            $new_filename = "trainer_" . $trainer_id . "_" . time() . "." . $file_ext;
            $target_file = $target_dir . $new_filename;

            if (move_uploaded_file($file_tmp, $target_file)) {
                // stored path to database
                $profile_pic_sql = ", profile_picture='$target_file'";
            }
        }
    }

    /* ------------------ UPDATE TRAINER DETAILS ------------------ */

    $sql = "UPDATE trainers SET 
                name='$name',
                phone='$phone',
                specialization='$specialization',
                email='$email'
                $profile_pic_sql
            WHERE trainer_id='$trainer_id'";

    if ($conn->query($sql)) {
        header("Location: trainer_profile.php");
        exit();
    } else {
        echo "Error updating profile: " . $conn->error;
    }
}

$sql = "SELECT * FROM trainers WHERE trainer_id='$trainer_id'";
$result = $conn->query($sql);
$trainer = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Trainer Profile</title>
    <style>
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(135deg, #1d2671, #c33764);
            color: #fff;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            margin-top: 100px;
            background: rgba(255, 255, 255, 0.12);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(0,0,0,0.3);
            width: 420px;
            text-align: center;
            backdrop-filter: blur(12px);
        }

        h2 {
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        input {
            padding: 10px;
            border: none;
            border-radius: 8px;
            outline: none;
            font-size: 16px;
            text-align: center;
        }

        input[type="file"] {
            background: rgba(255,255,255,0.2);
            padding: 12px;
            color: #fff;
            border-radius: 10px;
            cursor: pointer;
        }

        .btn-container {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 15px;
        }

        button, a {
            text-decoration: none;
            color: #fff;
            padding: 10px 18px;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        button {
            background: #00c6ff;
        }

        button:hover {
            background: #0072ff;
            box-shadow: 0 0 15px rgba(0, 114, 255, 0.6);
        }

        a.cancel-btn {
            background: #ff4b5c;
        }

        a.cancel-btn:hover {
            background: #d4145a;
            box-shadow: 0 0 15px rgba(255, 75, 92, 0.6);
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Edit Trainer Profile</h2>

        <form method="POST" enctype="multipart/form-data">

            <input type="text" name="name" value="<?php echo $trainer['name']; ?>" required>
            <input type="text" name="phone" value="<?php echo $trainer['phone']; ?>" required>
            <input type="text" name="specialization" value="<?php echo $trainer['specialization']; ?>" required>
            <input type="email" name="email" value="<?php echo $trainer['email']; ?>" required>

            <!-- File Upload -->
            <label style="font-size:16px;margin-top:10px;">Upload Profile Picture</label>
            <input type="file" name="profile_picture" accept="image/*">

            <div class="btn-container">
                <button type="submit">💾 Save Changes</button>
                <a href="trainer_profile.php" class="cancel-btn">✖ Cancel</a>
            </div>

        </form>
    </div>

</body>
</html>
