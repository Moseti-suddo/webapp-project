<?php
session_start();
include "db_connect.php";

if (!isset($_SESSION["Staff_ID"])) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET["admission_no"])) {
    echo "No student selected.";
    exit();
}

$admission_no = $_GET["admission_no"];

$sql = "SELECT * FROM students WHERE Admission_no = '$admission_no'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $student = $result->fetch_assoc();
} else {
    echo "Student not found.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Profile</title>
  <link rel="stylesheet" href="profile.css">
</head>
<body>

  <h2>Student Profile: <?php echo $student['Name']; ?></h2>

  <div class="profile-card">
  <p><strong>Admission No:</strong> <?php echo $student['Admission_no']; ?></p>
  <p><strong>Grade:</strong> <?php echo $student['Grade']; ?></p>
  <p><strong>Gender:</strong> <?php echo $student['Gender']; ?></p>
  <p><strong>Date of Birth:</strong> <?php echo $student['DOB']; ?></p>
  <p><strong>Address:</strong> <?php echo $student['Address']; ?></p>
  <p><strong>Parent Name:</strong> <?php echo $student['Parent_Name']; ?></p>
  <p><strong>Parent Contact:</strong> <?php echo $student['Parent_Contact']; ?></p>
  <p><strong>Emergency Contact:</strong> <?php echo $student['Emergency_Contact']; ?></p>
  <p><strong>Status:</strong> <?php echo $student['Status']; ?></p>

  </div>
  <br>
  <a href="student_dashboard.php">← Back to Dashboard</a>

</body>
</html>
