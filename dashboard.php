<?php
include "db_connect.php";
session_start();

if (!isset($_SESSION['Staff_ID'])) {
    header("Location: login.php");
    exit();
}

// Collect dashboard stats
$total_students = 0;
$total_staff = 0;
$present_today = 0;
$absent_today = 0;

$today = date('Y-m-d');

// Total students
$sql1 = "SELECT COUNT(*) AS total_students FROM students";
$result1 = $conn->query($sql1);
if ($result1) {
    $row1 = $result1->fetch_assoc();
    $total_students = $row1['total_students'];
}

// Total staff
$sql2 = "SELECT COUNT(*) AS total_staff FROM staff";
$result2 = $conn->query($sql2);
if ($result2) {
    $row2 = $result2->fetch_assoc();
    $total_staff = $row2['total_staff'];
}

// Attendance stats for today
$sql3 = "SELECT 
            SUM(Status = 'Present') AS present_count, 
            SUM(Status = 'Absent') AS absent_count
         FROM attendance 
         WHERE Date = '$today'";
$result3 = $conn->query($sql3);
if ($result3) {
    $row3 = $result3->fetch_assoc();
    $present_today = $row3['present_count'] ?? 0;
    $absent_today = $row3['absent_count'] ?? 0;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="dash.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

    <div class="dashboard-container">

        <!-- Sidebar -->
        <div class="sidebar">
            <h2 class="logo">Student Management System</h2>
            <nav>
                <ul>
                    <li><a href="attendance.php"> Mark Attendance</a></li>
                    <li><a href="student.php">Add Student</a></li>
                    <li><a href="attendance_report.php">Attendance Reports</a></li>
                    <li><a href="staff_list.php">Staff List</a></li>
                    <li><a href="student_dashboard.php">Student Dashboard</a></li>
                    <li><a href="login.php" class="logout">Log Out</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">

            <header class="header">
                <h1>School Dashboard</h1>
                <p>Welcome back, <span><?php echo $_SESSION['User_name'] ?? 'User'; ?>.</span></p>
            </header>

            <section class="stats">
                <div class="card">
                    <h3>Total Students</h3>
                    <p><?php echo $total_students; ?></p>
                </div>

                <div class="card">
                    <h3>Total Staff</h3>
                    <p><?php echo $total_staff; ?></p>
                </div>

                <div class="card">
                    <h3>Present Today</h3>
                    <p><?php echo $present_today; ?></p>
                </div>

                <div class="card">
                    <h3>Absent Today</h3>
                    <p><?php echo $absent_today; ?></p>
                </div>
            </section>
        </div>
    </div>

</body>

</html>