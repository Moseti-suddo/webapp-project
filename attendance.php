<?php

include "db_connect.php";


//Get the selected class from the drop down menu... default to grade 1
$selected_class = isset($_POST['class']) ? $_POST['class'] : 'grade 1';
$date = isset($_POST['date']) ? $_POST['date'] : null;


$sql = "SELECT Name, Admission_no FROM students WHERE Grade = '$selected_class'";
$result = $conn->query($sql);


if (isset($_POST["submit_attendance"])) {
    if (empty($_POST['date'])) {
        echo "<script>alert('Please select a date before submitting.');</script>";
        exit;
    }
    $date = $_POST['date'];
    // $class = $_POST['class'];





    if (!empty($_POST['status'])) {
        foreach ($_POST['status'] as $admission_no => $status) {
            $query = "INSERT INTO attendance (Admission_number, Date, Status, Class)
            VALUES ('$admission_no', '$date', 
            CASE 
                WHEN '$status' = 'P' THEN 'Present'
                WHEN '$status' = 'A' THEN 'Absent'
                WHEN '$status' = 'L' THEN 'Late'
            END,
            '$selected_class')
        ON DUPLICATE KEY UPDATE
            Status = VALUES(Status)";

            if (!mysqli_query($conn, $query)) {
                echo "<script>alert('Error saving attendance for $admission_no');</script>";
            }
        }
        echo "<script>alert('Attendance submitted successfully!');</script>";
    } else {
        echo "<script>alert('No attendance selected.');</script>";
    }
}




$row2 = $row3 = ['total_present' => 0, 'total_absent' => 0];
$row4 = ['total_students' => 0];

if (empty($date)) {
    echo "<p>Please select a date to view attendance summary.</p>";
} else {
    $sql2 = "SELECT COUNT(*) AS total_present FROM attendance WHERE Status = 'Present' AND Class = '$selected_class' AND Date = '$date' ";
    $result2 = $conn->query($sql2);

    if ($result2) {
        $row2 = $result2->fetch_assoc();
    } else {
        echo "Error running query: " . mysqli_error($conn);
    }

    $sql3 = "SELECT COUNT(*) AS total_absent FROM attendance WHERE Status = 'Absent' AND Class = '$selected_class' AND Date = '$date'";
    $result3 = $conn->query($sql3);

    if ($result3) {
        $row3 = $result3->fetch_assoc();
    } else {
        echo "Error running query: " . $conn->error;
    }
}

$sql4 = "SELECT COUNT(*) AS total_students FROM students WHERE Grade = '$selected_class'";
$result4 = $conn->query($sql4);

if ($result4) {
    $row4 = $result4->fetch_assoc();
} else {
    echo "Error running query: " . $conn->error;
}



?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance</title>
    <link rel="stylesheet" href="attendance.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>

<body>
    <div class="header">
        <h1>Student Attendance</h1>
        <p>Academic year: 2025</p>
    </div>

    <div class="sheet">
        <h1>Mark Attendance</h1>
        <hr>
        <hr>

        <div class="buttons"> <br>
            <a href="student.php">
                <button type="button">Add Student</button>
            </a>
            <br><br>
        </div>

        <form action="" method="POST">
            <div class="select">

                <!--Select is used to create dropdown menus...(name) - gives the data a name for form submission, (value) is whats sent to the server when the form is submitted -->

                <label for="class">Class:</label> <br>
                <select id="class" name="class" onchange="this.form.submit()">
                    <option value="grade 1" <?php if ($selected_class == 'grade 1') echo 'selected'; ?>>Grade 1</option>
                    <option value="grade 2" <?php if ($selected_class == 'grade 2') echo 'selected'; ?>>Grade 2</option>
                    <option value="grade 3" <?php if ($selected_class == 'grade 3') echo 'selected'; ?>>Grade 3</option>
                    <option value="grade 4" <?php if ($selected_class == 'grade 4') echo 'selected'; ?>>Grade 4</option>
                    <option value="grade 5" <?php if ($selected_class == 'grade 5') echo 'selected'; ?>>Grade 5</option>
                    <option value="grade 6" <?php if ($selected_class == 'grade 6') echo 'selected'; ?>>Grade 6</option>
                    <option value="grade 7" <?php if ($selected_class == 'grade 7') echo 'selected'; ?>>Grade 7</option>
                    <option value="grade 8" <?php if ($selected_class == 'grade 8') echo 'selected'; ?>>Grade 8</option>
                </select>




                <input type="date" id="date" name="date" required>
            </div>


            <table border="1">
                <tr>
                    <th>Name</th>
                    <th>Admission Number</th>
                    <th>Status</th>
                </tr>



                <!-- Make the table generate dynamically -->
                <?php


                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$row['Name']}</td>";
                        echo "<td>{$row['Admission_no']}</td>";
                        echo "<td>
                        <label><input type='radio' name='status[{$row['Admission_no']}]' value='P'>P</label>
                        <label><input type='radio' name='status[{$row['Admission_no']}]' value='A'>A</label>
                        <label><input type='radio' name='status[{$row['Admission_no']}]' value='L'>L</label>
                        </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr> 
                     <td colspan='3'> No Students Found in This Class. </td>
                    </tr>";
                }
                ?>


                <!-- <tr>
                <td>Null</td>
                <td>Null</td>
                <td> name puts all the radio buttons in one group
                    <label><input type="radio" name="status">P</label> 
                    <label><input type="radio" name="status">A</label> 
                    <label><input type="radio" name="status">L</label> 
                </td>
            </tr>                      -->
            </table>
            <br>

            <h4>Summary</h4>
            <p>Total Students: <?php echo $row4['total_students']; ?> </p>
            <p>Total Present: <?php echo $row2['total_present']; ?> </p>
            <p>Total Absent: <?php echo $row3['total_absent'] ?></p>


            <input type="submit" name="submit_attendance" value="Submit Attendance">
        </form>


    </div>

</body>

</html>