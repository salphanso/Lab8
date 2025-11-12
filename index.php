<?php
    $title = "Home"; // Sets the title for the header
    require_once './includes/header.php'; // Includes the header
?>

<div class="row justify-content-center">
    <div class="col-8">

        <h2 class="mt-4">Add New Client</h2>
        
        <form method="post" action="receive.php">
            
            <div class="mb-3">
                <label for="inputEmail" class="form-label">Email</label>
                <input type="email" class="form-control" id="inputEmail" name="email" required>
            </div>
            
            <div class="mb-3">
                <label for="inputAddress" class="form-label">Address</label>
                <input type="text" class="form-control" id="inputAddress" name="address" required>
            </div>

            <div class="row mb-3">
                <div class="col">
                    <label for="inputCity" class="form-label">City</label>
                    <input type="text" class="form-control" id="inputCity" name="city" required>
                </div>
                <div class="col">
                    <label for="inputProvince" class="form-label">Province</label>
                    <select id="inputProvince" class="form-select" name="province" required>
                        <option value="" disabled selected>Choose...</option>
                        <option>Alberta</option>
                        <option>British Columbia</option>
                        <option>Manitoba</option>
                        <option>New Brunswick</option>
                        <option>Newfoundland and Labrador</option>
                        <option>Northwest Territories</option>
                        <option>Nova Scotia</option>
                        <option>Nunavut</option>
                        <option>Ontario</option>
                        <option>Prince Edward Island</option>
                        <option>Quebec</option>
                        <option>Saskatchewan</option>
                        <option>Yukon</option>
                    </select>
                </div>
                <div class="col">
                    <label for="inputAreaCode" class="form-label">Area Code</label>
                    <input type="text" class="form-control" id="inputAreaCode" name="postalcode" required>
                </div>
            </div>
            
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>

        <a href="viewrecords.php" class="btn btn-info w-100 mt-5">View Records</a>


        <form action="delete.php" method="post" class="mt-3 mb-5">
            <div class="input-group">
                <input type="number" class="form-control" name="delete_id" placeholder="Primary Key" required style="background-color: #90EE90;">
                
                <button class="btn btn-danger" type="submit">To delete a record, click this button</button>
            </div>
        </form>

    </div> </div> <?php
    require_once './includes/footer.php'; // Includes the footer
?>