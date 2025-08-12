<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Information</title>
    <link rel="stylesheet" href="info_style.css">
    
</head>
<body>
    <div class="container">

        <h1> Admin Informations </h1>


    <?php
    session_start(); 

    // Check if the user is logged in
    if (!isset($_SESSION['A_ID'])) {
        header("Location: Admin.php"); 
        exit();
    }

    $hostName = "localhost";
    $dbUser = "root";
    $dbPassword = "";
    $dbName = "educational_management_system";
    $conn = mysqli_connect($hostName, $dbUser, $dbPassword, $dbName);
    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $A_ID = $_SESSION['A_ID']; 

    // Query to select only the logged-in user's information
    $sql = "SELECT * FROM Admin WHERE A_ID = '$A_ID'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        echo "<table border='1'>

        <tr>
                
            <th>A_ID</th>
            <th>Email</th>
            <th>Phone_no</th>
            <th>Address</th>

            <th>First_Name</th>
            <th>Last_Name</th>
            <th>Office_room_no</th>
            <th>Position</th>
            
            <th>Date_of_birth</th>
    
        </tr>";

    

    while($row = mysqli_fetch_assoc($result))

    {

        echo "<tr>

            <td>" . $row['A_ID'] . "</td>
            <td>" . $row['Email'] . "</td>
            <td>" . $row['Phone_no'] . "</td>
            <td>" . $row['Address'] . "</td>

            <td>" . $row['First_Name'] . "</td>

            <td>" . $row['Last_Name'] . "</td>
            <td>" . $row['Office_room_no'] . "</td>
            <td>" . $row['Position'] . "</td>
            <td>" . $row['Date_of_birth'] . "</td>


    

        </tr>";

        }

        echo "</table>";
    } else {
        echo "<p>No information found for Admin ID: $A_ID.</p>";
    }

    mysqli_close($conn);
    ?> 
    </div>
</body>
</html>


