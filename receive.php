<?php
    $title = "Success";
    require_once './includes/header.php';
    require_once './db/conn.php';
?>

<div class="container text-center">
    <h1 class="mt-5">Record Submission</h1>

    <?php
        // Check if the form was submitted using POST
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            
            // Get variables from the form
            $email = $_POST['email'];
            $address = $_POST['address'];
            $city = $_POST['city'];
            $province = $_POST['province'];
            $postal_code = $_POST['postalcode']; 

            // Create an SQL INSERT query
            $sql = "INSERT INTO client_info (email, address, city, province, postalcode) 
                    VALUES ('$email', '$address', '$city', '$province', '$postal_code')";

            // Execute the query and check for success
            if (mysqli_query($conn, $sql)) {
                echo "<div class='alert alert-success mt-3' role='alert'>Record added successfully!</div>";
            } else {
                echo "<div class='alert alert-danger mt-3' role='alert'>Error: " . mysqli_error($conn) . "</div>";
            }

        } else {
            echo "<div class='alert alert-warning mt-3' role='alert'>No data submitted. Please use the form.</div>";
        }
    ?>
    
    <a href="index.php" class="btn btn-primary mt-3">Back to Form</a>
    <a href="viewrecords.php" class="btn btn-info mt-3">View All Records</a>
</div>

<?php
    require_once './includes/footer.php';
?>