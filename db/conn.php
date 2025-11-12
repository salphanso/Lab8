<?php
    $servername = "localhost";
    $username = "root";
    
    // IMPORTANT: The MAMP default password is "root".
    // Your slide said "" (empty), but MAMP needs "root".
    $password = "root"; 
    
    $dbname = "client";

    // Create connection
    $conn = mysqli_connect($servername, $username, $password, $dbname);

    // Check connection
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }
?>