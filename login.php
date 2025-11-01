<?php

session_start(); //session lets you store user info while they are logged in

include "db_connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST"){
  $id = strtoupper($_POST["id"]);
  $password = $_POST["password"];


  $sql = "SELECT Staff_ID, User_name, Password, Role FROM users WHERE Staff_ID = '$id' ";
  $result = $conn->query($sql);

    if($result->num_rows > 0){
      $row = $result->fetch_assoc();
      $hash = $row["Password"];


        if(password_verify($password, $hash)){

         // Store user info in session.... (session variables stored)
         $_SESSION["Staff_ID"] = $row["Staff_ID"];
         $_SESSION["User_name"] = $row["User_name"];
         $_SESSION["Role"] = $row["Role"];

         if ($row["Role"] === "admin") {
                header("Location: admin_dashboard.php");
            } else {
                header("Location: dashboard.php");
            }
            exit(); // Always exit after header redirect

      }
        else{
        echo"<script>alert('Invalid password');</script>";
      }

      }


    else{
      echo"<script>alert('Invalid Staff ID or Password');</script>";
    }
  }

// else{
//     echo"Error:" . $conn->error;
//   }

$conn->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School Management System - Login</title>
    <link rel="stylesheet" href="log.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>
<body>

    <div class="auth-container">
    <form action="login.php" method="POST" class="auth-form">
        <h2 id="log" class="form-title">Log in</h2>
        <label for="num">Staff Id: </label>
        <input type="text" id="num" name="id" placeholder="Enter Staff Id" required> <br>
        <label for="pass">Password: </label>
        <input type="password" id="pass" name="password" placeholder="Enter Password" required> <br>
        <button type="submit" id="submit" class="btn-submit">Log in</button>
        <p id="acc" class="account-text">Don't have an account? <a href="registration.php">Register</a></p>
    </form>

    </div> 