<?php
session_start();
include "db_connect.php";

// Ensure user is logged in
if (!isset($_SESSION["Staff_ID"])) {
    header("Location: login.php");
    exit();
}

// Fetch all students
$sql = "SELECT Name, Admission_no, Grade, Status FROM students ORDER BY Grade, Name";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Dashboard</title>
  <link rel="stylesheet" href="s_dashboard.css">
</head>
<body>

  <div class="container">
    <header>
      <h1>🎓 Student Dashboard</h1>
      <p class="welcome">Welcome, <strong><?php echo htmlspecialchars($_SESSION["User_name"]); ?></strong></p>
    </header>

    <section class="table-section">
      <table>
        <thead>
          <tr>
            <th>Admission No</th>
            <th>Name</th>
            <th>Grade</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>{$row['Admission_no']}</td>";
                echo "<td>{$row['Name']}</td>";
                echo "<td>{$row['Grade']}</td>";
                echo "<td><span class='status ".strtolower($row['Status'])."'>{$row['Status']}</span></td>";
                echo "<td class='actions'>
                        <a class='view' href='student_profile.php?admission_no={$row['Admission_no']}'>View</a>
                        <a class='edit' href='edit_student.php?admission_no={$row['Admission_no']}'>Edit</a>
                        <a class='delete' href='delete_student.php?admission_no={$row['Admission_no']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5' class='no-data'>No students found.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </section>

    <div class="button-container">
      <a href="student.php" class="btn add">Add New Student</a>
      <a href="login.php" class="btn logout">Logout</a>
    </div>
  </div>

</body>
</html>
