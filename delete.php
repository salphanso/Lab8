<?php
    $title = "Delete Record";
    require_once './includes/header.php';
    require_once './db/conn.php';
?>

<div class="container text-center">
    <h1 class="mt-5">Delete Operation</h1>

    <?php
        // Check if the page was accessed via a POST request
        if($_SERVER["REQUEST_METHOD"] == "POST"){
            
            // Get the ID from the delete form
            $id = $_POST['delete_id'];
            
            // Create the SQL DELETE query
            $sql = "DELETE FROM client_info WHERE client_id = $id";
            
            // Execute the query
            if (mysqli_query($conn, $sql)) {
                // Provide success feedback
                echo "<div class='alert alert-success mt-3' role='alert'>Record deleted successfully!</div>";
            } else {
                // Provide error feedback
                echo "<div class='alert alert-danger mt-3' role='alert'>Error deleting record: " . mysqli_error($conn) . "</div>";
            }

        } else {
            // Show a message if someone accesses this page directly
            echo "<div class='alert alert-info mt-3' role='alert'>Please use the delete form on the home page.</div>";
        }

        // Add navigation buttons
        echo '<a href="viewrecords.php" class="btn btn-info mt-3">View All Records</a>';
        echo '<a href="index.php" class="btn btn-secondary mt-3 ms-2">Back to Home</a>';
    ?>
</div>

<?php
    require_once './includes/footer.php';
?>