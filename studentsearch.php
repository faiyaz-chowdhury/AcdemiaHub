<?php
include ("database.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Title Data</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
     <link rel="stylesheet" href="search.css">
</head>
<body>
    <div class="container my-5">
        <h1>Student Informations</h1>
        <form method="post">
            <input type="text" placeholder="Search Students" name="search">
            <button class="btn btn-dark btn-sm" name="Submit">Search</button>
        </form>
        <div class="container my-5">
            <table class="table">
                <?php
                if (isset($_POST["Submit"])) {
                    $search=$_POST["search"];
                    $sql= "SELECT * FROM Student WHERE S_ID = '$search' or First_Name = '$search' or Last_Name = '$search' or Major = '$search' or Email = '$search'" ;
                    $result=mysqli_query($conn,$sql);
                    if($result){
                        if(mysqli_num_rows($result)>0){
                            echo "<thead>
                            <tr>
                            <th>S Id</th>
                            <th>Major</th>
                            <th>Email</th>
                            <th>Phone No</th>
                            <th>Address</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Date of Birth</th>
                            <th>Verification</th>
                            </tr>
                            </thead>
                            <tbody>";
                            while($row=mysqli_fetch_assoc($result)){
                                echo "<tr>
                                <td>".$row["S_ID"]."</td>
                                <td>".$row["Major"]."</td>
                                <td>".$row["Email"]."</td>
                                <td>".$row["Phone_no"]."</td>
                                <td>".$row["Address"]."</td>
                                <td>".$row["First_Name"]."</td>
                                <td>".$row["Last_Name"]."</td>
                                <td>".$row["Date_of_birth"]."</td>
                                <td>".$row["Verification"]."</td>
                                </tr>";
                            }
                            echo "</tbody>";
                        }
                        else{
                            echo "No Data Found";
                        }                   
                    }
                }

                ?>


            </table>
        </div>

    </body>
</html>