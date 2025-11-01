<?php

include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $id = $_POST['staff_id'];
  $name = $_POST['name'];

  $sql = "INSERT INTO staff (Name, Staff_id)
            VALUES('$name', '$id')";

  if ($conn->query($sql) === TRUE) {
    echo "<script> alert('Staff member added') </script>";
    // header('Location: admin.html');
    // exit(); //always use exit after header to prevent further code execution
  } else {
    echo "Error: " . $conn->error;
  }
}

$conn->close();

?>




<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin</title>
  <link rel="stylesheet" href="admin.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">


  <style>
    /* 
    header {
      background: #4CAF50;
      color: white;
      padding: 15px;
      text-align: center;
    }
    nav {
      background: #333;
      padding: 10px;
    }
    nav a {
      color: white;
      margin-right: 15px;
      text-decoration: none;
    }
    nav a:hover {
      text-decoration: underline;
    }
 */
  </style>
</head>

<body>



  <header>
    <h1>Admin Dashboard</h1>
  </header>

  <!-- <nav>
        <a href="admin.html">Home</a>
        <a href="add_staff.html">Add Staff</a>
        <a href="view_staff.php">View Staff</a>
        <a href="logout .php">Logout</a>
        </nav> -->


  <div class="signIn">
    <form action="admin.php" method="POST">
      <h3 style="font-size: 25px;" id="log">Add New Staff</h3>

      <label for="id">Staff Id: </label>
      <input type="text" id="id" name="staff_id" required> <br>
      <label for="name">Name: </label>
      <input type="text" id="name" name="name" required> <br>
      <button type="submit" id="submit">Add Staff</button>
      <!--<p id="acc">Don't have an account? <a href="reg.html">Register</a></p> -->
    </form>

  </div>