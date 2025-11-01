

<?php
   include "db_connect.php";

   if($_SERVER["REQUEST_METHOD"] === "POST"){
        $name = $_POST["name"];
        $id = strtoupper(trim($_POST["id"]));
        $email = $_POST["email"];
        $password = $_POST["password"];

        $ver = "SELECT Name, Staff_id FROM staff WHERE Staff_id = '$id' ";
        $result = $conn->query($ver);

        if($result && $result->num_rows > 0){
            $row = $result->fetch_assoc();


            //Check if user is already registered
                    $checkUser = "SELECT * FROM users WHERE Staff_ID = '$id'";          
                    $exists = $conn->query($checkUser);
                    if ($exists && $exists->num_rows > 0) {
                        echo "This Staff ID is already registered.";
                        exit;
                    }


            if($row["Staff_id"] === $id ){
                    $hash = password_hash($password, PASSWORD_DEFAULT);

                    $sql = "INSERT INTO users(Staff_ID, User_name, Email, Password)
                            VALUES('$id', '$name', '$email', '$hash')";

                    if($conn->query($sql) === TRUE){
                        $conn->query("UPDATE staff SET Status = 'registered' WHERE Staff_id = '$id' ");
                        echo"Registration successful";
                    }

                    else{
                        echo"Error saving user: ". $conn->error;
                    }
            }
            else{
                echo"Invalid Staff ID";
            }
        }

        else{
            echo"Error: " . $conn->error;
            echo"Staff ID invalid or already used";
        }

   }


$conn->close();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="log.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
</head>




<body>
  <div class="auth-container">
    <form action="registration.php" method="POST" class="auth-form">
      <h2 class="form-title">Register</h2>

      <label for="name">Name:</label>
      <input type="text" id="name" name="name" placeholder="Enter Name" required>

      <label for="num">Staff ID:</label>
      <input type="text" id="num" name="id" placeholder="Enter Staff ID" required>

      <label for="email">Email:</label>
      <input type="email" id="email" name="email" placeholder="Enter Email" required>

      <label for="pass">Password:</label>
      <input type="password" id="pass" name="password" placeholder="Enter Password" required>

      <button type="submit" id="submit" class="btn-submit">Register</button>

      <p class="account-text">Already have an account? 
        <a href="login.php">Log in</a>
      </p>
    </form>
  </div>
</body>

</html>




