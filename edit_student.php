<?php
include "db_connect.php";

// ✅ Step 1: Get admission number from URL
if (!isset($_GET['admission_no'])) {
    die("Admission number not provided.");
}
$admission_no = $_GET['admission_no'];

// ✅ Step 2: Fetch student details
$sql = "SELECT * FROM students WHERE Admission_no = '$admission_no'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("Student not found!");
}

$student = $result->fetch_assoc();


// ✅ Step 3: Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $dob = $_POST['dob'];
    $grade = $_POST['grade'];
    $address = $_POST['address'];
    $parent_name = $_POST['parent_name'];
    $parent_contact = $_POST['parent_contact'];
    $emergency_contact = $_POST['emergency_contact'];
    $status = $_POST['status'];
    $admission_no = $_POST['admission_no'];

    $update_sql = "UPDATE students 
                   SET Name='$name', Gender='$gender', DOB='$dob', Grade='$grade',
                       Address='$address', Parent_Name='$parent_name', 
                       Parent_Contact='$parent_contact', Emergency_Contact='$emergency_contact',
                       Status='$status'
                   WHERE Admission_no='$admission_no'";

    if ($conn->query($update_sql)) {
        echo "<script>alert('Student updated successfully!'); 
              window.location.href='view_students.php';</script>";
    } else {
        echo "<script>alert('Error updating student: " . addslashes($conn->error) . "');</script>";
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="student.css">
</head>
<body>
    <h1>Edit Student</h1>

    <form method="POST">
        <label>Full Name:</label><br>
        <input type="text" name="name" value="<?php echo $student['Name']; ?>" required><br><br>

        <label>Gender:</label><br>
        <select name="gender">
            <option value="Male" <?php if ($student['Gender']=='Male') echo 'selected'; ?>>Male</option>
            <option value="Female" <?php if ($student['Gender']=='Female') echo 'selected'; ?>>Female</option>
        </select><br><br>

        <label>Date of Birth:</label><br>
        <input type="date" name="dob" value="<?php echo $student['DOB']; ?>"><br><br>

        <label>Grade/Class:</label><br>
        <select name="grade">
            <?php
            $grades = ["grade 1","grade 2","grade 3","grade 4","grade 5","grade 6","grade 7","grade 8"];
            foreach ($grades as $g) {
                $sel = ($student['Grade'] == $g) ? "selected" : "";
                echo "<option value='$g' $sel>$g</option>";
            }
            ?>
        </select><br><br>

        <label>Address:</label><br>
        <input type="text" name="address" value="<?php echo $student['Address']; ?>"><br><br>

        <label>Parent Name:</label><br>
        <input type="text" name="parent_name" value="<?php echo $student['Parent_Name']; ?>"><br><br>

        <label>Parent Contact:</label><br>
        <input type="text" name="parent_contact" value="<?php echo $student['Parent_Contact']; ?>"><br><br>

        <label>Emergency Contact:</label><br>
        <input type="text" name="emergency_contact" value="<?php echo $student['Emergency_Contact']; ?>"><br><br>

        <label>Status:</label><br>
        <select name="status">
            <option value="Active" <?php if ($student['Status']=='Active') echo 'selected'; ?>>Active</option>
            <option value="Transferred" <?php if ($student['Status']=='Transferred') echo 'selected'; ?>>Transferred</option>
            <option value="Inactive" <?php if ($student['Status']=='Inactive') echo 'selected'; ?>>Inactive</option>
        </select><br><br>

        <label>Admission Number:</label><br>
        <input type="text" name="admission_no" value="<?php echo $student['Admission_no']; ?>" required><br><br>

        <button type="submit">Update Student</button>
        <a href="student_dashboard.php"><button type="button">Cancel</button></a>
    </form>
</body>
</html>
