
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>
    <link rel="stylesheet" href="info_style.css">
</head>
<body>
    <div class="container">
        <h1>Student Information</h1>
    


    <?php
    session_start(); 

    // Check if the user is logged in
    if (!isset($_SESSION['S_ID'])) {
        header("Location: Student.php"); 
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
    $S_ID= $_SESSION['S_ID'];
    //extra part///////
    $sql = "SELECT * FROM Student WHERE S_ID = '$S_ID'";
    $result = mysqli_query($conn, $sql);



    ////extra part end
    #mysqli_connect("educational_management_system", $con);

    

    if (mysqli_num_rows($result) > 0) {

    
        echo "<table border='1'>

        <tr>
            
            <th>S_ID</th>
            <th>Major</th>
            <th>Email</th>
            <th>Phone_no</th>
            <th>Address</th>

            <th>First_name</th>

            <th>Last_name</th>

            <th>Date_of_birth</th>


        </tr>";

    

        while($row = mysqli_fetch_assoc($result)){



        echo "<tr>

            <td>" . $row['S_ID'] ."</td>
            <td>" . $row['Major'] . "</td>
            <td>" . $row['Email'] . "</td>
            <td>" . $row['Phone_no'] . "</td>
            <td>" . $row['Address'] . "</td>

            <td>" . $row['First_name'] . "</td>

            <td>" . $row['Last_name'] . "</td>

            <td>" . $row['Date_of_birth'] . "</td>


        </tr>";

        }

        echo "</table>";
    } else {
        echo "<p>No information found for Student ID: $S_ID.</p>";
    }

    mysqli_close($conn);
    ?>
    </div>
</body>
</html>


