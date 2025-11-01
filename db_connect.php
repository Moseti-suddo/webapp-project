<?php
$host = "localhost";
$username = "root";
$pass = "";
$db_name = "school_system";


$conn = new mysqli($host, $username, $pass, $db_name);

if($conn->connect_error){
    die("Connection failed: ". $conn->connect_error);
    echo" Error: ". $conn->error;
}

// else{
//     echo "<script>alert('Connected successfully')</script>";
// }

?>