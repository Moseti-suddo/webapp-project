 <?php
    include "db_connect.php";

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

        if (!empty($name) && !empty($admission_no) && !empty($grade)) {
            $sql = "INSERT INTO students 
                (Name, Gender, DOB, Grade, Address, Parent_Name, Parent_Contact, Emergency_Contact, Status, Admission_no)
                VALUES 
                ('$name', '$gender', '$dob', '$grade', '$address', '$parent_name', '$parent_contact', '$emergency_contact', '$status', '$admission_no')";

            if ($conn->query($sql)) {
                echo "<script>alert('Student added successfully!');
            window.location.href='attendance.php';</script>";
            } else {
                echo "<script>alert('Database Error: " . addslashes($conn->error) . "');</script>";
            }
        } else {
            echo "<script>alert('Name, Grade, and Admission Number are required fields.');</script>";
        }
    }
    ?>

 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Add Student</title>
     <link rel="stylesheet" href="student.css">
 </head>

 <body>
     <!-- <div class="container"> -->
     <h1>Add New Student</h1>
     <form method="POST" action="">
         <label>Full Name:</label><br>
         <input type="text" name="name" required><br><br>

         <label>Gender:</label><br>
         <select name="gender">
             <option value="">--Select Gender--</option>
             <option value="Male">Male</option>
             <option value="Female">Female</option>
         </select><br><br>

         <label>Date of Birth:</label><br>
         <input type="date" name="dob"><br><br>

         <label>Grade/Class:</label><br>
         <select name="grade" required>
             <option value="">--Select Grade--</option>
             <option value="grade 1">Grade 1</option>
             <option value="grade 2">Grade 2</option>
             <option value="grade 3">Grade 3</option>
             <option value="grade 4">Grade 4</option>
             <option value="grade 5">Grade 5</option>
             <option value="grade 6">Grade 6</option>
             <option value="grade 7">Grade 7</option>
             <option value="grade 8">Grade 8</option>
         </select><br><br>

         <label>Address:</label><br>
         <input type="text" name="address"><br><br>

         <label>Parent Name:</label><br>
         <input type="text" name="parent_name"><br><br>

         <label>Parent Contact:</label><br>
         <input type="text" name="parent_contact"><br><br>

         <label>Emergency Contact:</label><br>
         <input type="text" name="emergency_contact"><br><br>

         <label>Status:</label><br>
         <select name="status">
             <option value="Active">Active</option>
             <option value="Transferred">Transferred</option>
             <option value="Inactive">Inactive</option>
         </select><br><br>

         <label>Admission Number:</label><br>
         <input type="text" name="admission_no" required><br><br>

         <button type="submit">Add Student</button>
         <a href="attendance.php"><button type="button">Back</button></a>
     </form>
     <!-- </div> -->
 </body>

 </html>