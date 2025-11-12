<?php
    $title = "View Records";
    require_once './includes/header.php';
    require_once './db/conn.php';
?>

<h1 class="mt-5 text-center">View All Records</h1>

<table class="table table-striped table-bordered mt-4">
    <thead class="table-dark">
        <tr>
            <th>Client ID</th>
            <th>Email</th>
            <th>Address</th>
            <th>City</th>
            <th>Province</th>
            <th>Postal Code</th>
        </tr>
    </thead>
    <tbody>
        <?php
            // Construct a SQL SELECT query
            $sql = "SELECT * FROM client_info WHERE 1";
            // Execute the query
            $result = mysqli_query($conn, $sql);

            // Check if the query was successful
            if($result){
                // Check if there are any rows returned
                if(mysqli_num_rows($result) > 0){
                    // Loop through all rows in the result set
                    while($row = mysqli_fetch_assoc($result)){
                        // Display the data in table rows
                        echo "<tr>";
                        echo "<td>" . $row["client_id"] . "</td>";
                        echo "<td>" . $row["email"] . "</td>";
                        echo "<td>" . $row["address"] . "</td>";
                        echo "<td>" . $row["city"] . "</td>";
                        echo "<td>" . $row["province"] . "</td>";
                        echo "<td>" . $row["postalcode"] . "</td>";
                        echo "</tr>";
                    }
                } else {
                    // If no records are found
                    echo "<tr><td colspan='6' class='text-center'>No records found</td></tr>";
                }
            } else {
                // If the query itself failed
                echo "<tr><td colspan='6' class='text-center'>Error executing query: " . mysqli_error($conn) . "</td></tr>";
            }
        ?>
    </tbody>
</table>

<a href="index.php" class="btn btn-primary mt-3">Back to Home</a>

<?php
    require_once './includes/footer.php';
?>