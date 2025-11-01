<?php
session_start();
include "db_connect.php";

// Check login
if (!isset($_SESSION["Staff_ID"])) {
    header("Location: login.php");
    exit();
}

// Default filters
$selected_class = isset($_POST['class']) ? $_POST['class'] : 'grade 1';
$start_date = isset($_POST['start_date']) ? $_POST['start_date'] : '';
$end_date = isset($_POST['end_date']) ? $_POST['end_date'] : '';

// Build query
$where = "WHERE a.Class = '$selected_class'";
if (!empty($start_date) && !empty($end_date)) {
    $where .= " AND a.Date BETWEEN '$start_date' AND '$end_date'";
}

$sql = "
    SELECT 
        s.Name, 
        s.Admission_no,
        COUNT(CASE WHEN a.Status = 'Present' THEN 1 END) AS PresentDays,
        COUNT(CASE WHEN a.Status = 'Absent' THEN 1 END) AS AbsentDays,
        COUNT(CASE WHEN a.Status = 'Late' THEN 1 END) AS LateDays,
        COUNT(a.Status) AS TotalMarked
    FROM students s
    LEFT JOIN attendance a ON s.Admission_no = a.Admission_number
    $where
    GROUP BY s.Admission_no, s.Name
    ORDER BY s.Name
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Attendance Report</title>
  <link rel="stylesheet" href="report.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>

  <header class="header">
    <h1>Attendance Reports</h1>
    <p>View attendance summaries by class and date range</p>
  </header>

  <div class="container">

    <form method="POST" action="" class="filter-form">
      <div class="form-group">
        <label for="class">Class:</label>
        <select name="class">
          <?php
          for ($i = 1; $i <= 8; $i++) {
              $grade = "grade $i";
              $selected = ($selected_class == $grade) ? 'selected' : '';
              echo "<option value='$grade' $selected>Grade $i</option>";
          }
          ?>
        </select>
      </div>

      <div class="form-group">
        <label for="start_date">From:</label>
        <input type="date" name="start_date" value="<?php echo $start_date; ?>">
      </div>

      <div class="form-group">
        <label for="end_date">To:</label>
        <input type="date" name="end_date" value="<?php echo $end_date; ?>">
      </div>

      <button type="submit" class="btn generate">Generate Report</button>
    </form>

    <section class="table-section">
      <table>
        <thead>
          <tr>
            <th>Student Name</th>
            <th>Admission No</th>
            <th>Days Present</th>
            <th>Days Absent</th>
            <th>Days Late</th>
            <th>Total Recorded</th>
          </tr>
        </thead>
        <tbody>
        <?php
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['Name']}</td>
                        <td>{$row['Admission_no']}</td>
                        <td class='present'>{$row['PresentDays']}</td>
                        <td class='absent'>{$row['AbsentDays']}</td>
                        <td class='late'>{$row['LateDays']}</td>
                        <td>{$row['TotalMarked']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='6' class='no-data'>No attendance records found for this selection.</td></tr>";
        }
        ?>
        </tbody>
      </table>
    </section>

    <div class="back-button">
      <a href="dashboard.php" class="btn back">← Back to Dashboard</a>
    </div>
  </div>

</body>
</html>
