<?php
include ("database.php");

if(isset($_GET["S_ID"])){
    $S_ID = $_GET["S_ID"];
    $sql = "SELECT * FROM Student WHERE S_ID = '$S_ID'";
    $result = mysqli_query($conn, $sql);
    if($result){
        $row = mysqli_fetch_assoc($result);
        $Major = $row["Major"];
        $Email = $row["Email"];
        $Phone_no = $row["Phone_no"];
        $First_Name = $row["First_Name"];
        $Last_Name = $row["Last_Name"];
        $Date_of_birth = $row["Date_of_birth"];
        $Verification = $row["Verification"];
    }
}

if(isset($_POST["update"])){
    $S_ID = $_POST["S_ID"];
    $Major = $_POST["Major"];
    $Email = $_POST["Email"];
    $Phone_no = $_POST["Phone_no"];
    $First_Name = $_POST["First_Name"];
    $Last_Name = $_POST["Last_Name"];
    $Date_of_birth = $_POST["Date_of_birth"];
    $Verification = $_POST["Verification"];

    $sql = "UPDATE Student SET Major = '$Major', Email = '$Email', Phone_no = '$Phone_no', First_Name = '$First_Name', Last_Name = '$Last_Name', Date_of_birth = '$Date_of_birth', Verification = '$Verification' WHERE S_ID = '$S_ID'";
    $result = mysqli_query($conn, $sql);
    if($result){
        echo "Student information updated successfully!";
    } else {
        echo "Error updating student information: " . mysqli_error($conn);
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student Information</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="search.css"> <!-- Added link to search.css -->
</head>
<body>
    <div class="container">
        <h1>Update Student Information</h1>
        <form method="post">
            <input type="hidden" name="S_ID" value="<?php echo $S_ID; ?>">
            <div class="form-group">
                <label for="Major">Major:</label>
                <input type="text" class="form-control" id="Major" name="Major" value="<?php echo $Major; ?>">
            </div>
            <div class="form-group">
                <label for="Email">Email:</label>
                <input type="email" class="form-control" id="Email" name="Email" value="<?php echo $Email; ?>">
            </div>
            <div class="form-group">
                <label for="Phone_no">Phone No:</label>
                <input type="text" class="form-control" id="Phone_no" name="Phone_no" value="<?php echo $Phone_no; ?>">
            </div>
            <div class="form-group">
                <label for="First_Name">First Name:</label>
                <input type="text" class="form-control" id="First_Name" name="First_Name" value="<?php echo $First_Name; ?>">
            </div>
            <div class="form-group">
                <label for="Last_Name">Last Name:</label>
                <input type="text" class="form-control" id="Last_Name" name="Last_Name" value="<?php echo $Last_Name; ?>">
            </div>
            <div class="form-group">
                <label for="Date_of_birth">Date of Birth:</label>
                <input type="date" class="form-control" id="Date_of_birth" name="Date_of_birth" value="<?php echo $Date_of_birth; ?>">
            </div>
            <div class="form-group">
                <label for="Verification">Verification:</label>
                <input type="text" class="form-control" id="Verification" name="Verification" value="<?php echo $Verification; ?>">
            </div>
            <button type="submit" class="btn btn-primary" name="update">Update</button>
        </form>
    </div>
    
</body>
</html>